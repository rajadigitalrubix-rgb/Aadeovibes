<?php
declare(strict_types=1);

namespace AadeoVibes\App\Core;

/**
 * Base Controller
 *
 * Provides shared functionality for all controllers:
 * - View rendering
 * - JSON responses
 * - Redirects
 * - Authentication helpers
 * - CSRF helpers
 */
abstract class BaseController
{
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ──────────────────────────────────────────
    // View Rendering
    // ──────────────────────────────────────────

    /**
     * Render a view template with data.
     *
     * @param string $view   Relative path to view (e.g., 'customer/home/index')
     * @param array  $data   Data to extract into view scope
     * @param int    $status HTTP status code
     */
    protected function render(string $view, array $data = [], int $status = 200): void
    {
        http_response_code($status);

        // Make data available in view scope
        extract($data, EXTR_SKIP);

        // Add CSRF token and current user to all views
        $csrfToken   = $this->getCsrfToken();
        $currentUser = $this->getCurrentUser();

        // Inject global site settings into every view (used by footer for logo, social links, etc.)
        if (!isset($siteSettings)) {
            try {
                $rawSettings = $this->db->fetchAll("SELECT `key`, `value` FROM settings");
                $siteSettings = [];
                foreach ($rawSettings as $row) {
                    $siteSettings[$row['key']] = $row['value'];
                }
            } catch (\Exception $e) {
                $siteSettings = [];
            }
        }

        if (!isset($topCategories)) {
            try {
                $allCats = $this->db->fetchAll("SELECT * FROM categories WHERE is_active = 1 ORDER BY name ASC");
                $topCategories = [];
                $subCats = [];
                foreach ($allCats as $cat) {
                    if (empty($cat['parent_id'])) {
                        $topCategories[$cat['id']] = $cat;
                        $topCategories[$cat['id']]['children'] = [];
                    } else {
                        $subCats[] = $cat;
                    }
                }
                foreach ($subCats as $sub) {
                    if (isset($topCategories[$sub['parent_id']])) {
                        $topCategories[$sub['parent_id']]['children'][] = $sub;
                    }
                }
            } catch (\Exception $e) {
                $topCategories = [];
            }
        }

        $viewFile = VIEWS_PATH . '/' . $view . '.php';

        if (!file_exists($viewFile)) {
            error_log("View not found: $viewFile");
            $this->renderError(500);
            return;
        }

        require $viewFile;
    }

    /**
     * Render an error page.
     */
    protected function renderError(int $status): void
    {
        http_response_code($status);
        $errorView = VIEWS_PATH . "/customer/errors/$status.php";
        if (file_exists($errorView)) {
            require $errorView;
        } else {
            echo "<h1>$status Error</h1>";
        }
    }

    /**
     * Shortcut for 404.
     */
    protected function notFound(): void
    {
        $this->renderError(404);
    }

    // ──────────────────────────────────────────
    // JSON Responses
    // ──────────────────────────────────────────

    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        exit;
    }

    protected function jsonSuccess(array $data = [], string $message = 'Success'): void
    {
        $this->json(['success' => true, 'message' => $message, 'data' => $data]);
    }

    protected function jsonError(string $message, int $status = 400, array $errors = []): void
    {
        $this->json(['success' => false, 'message' => $message, 'errors' => $errors], $status);
    }

    // ──────────────────────────────────────────
    // Redirects
    // ──────────────────────────────────────────

    protected function redirect(string $url, int $status = 302): never
    {
        http_response_code($status);
        header("Location: $url");
        exit;
    }

    protected function redirectBack(): never
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        $this->redirect($referer);
    }

    // ──────────────────────────────────────────
    // CSRF Protection
    // ──────────────────────────────────────────

    protected function getCsrfToken(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    protected function validateCsrf(): void
    {
        $token = $_POST['_csrf_token'] ?? $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

        if (!hash_equals($_SESSION['_csrf_token'] ?? '', $token)) {
            $this->jsonError('Invalid security token. Please refresh and try again.', 403);
        }
    }

    // ──────────────────────────────────────────
    // Authentication
    // ──────────────────────────────────────────

    protected function getCurrentUser(): ?array
    {
        if (!isset($_SESSION['user_id'])) {
            return null;
        }

        return $this->db->fetchOne(
            'SELECT id, email, first_name, last_name, role, status FROM users WHERE id = ?',
            [$_SESSION['user_id']]
        );
    }

    protected function requireAuth(): void
    {
        if (!isset($_SESSION['user_id'])) {
            if ($this->isAjax()) {
                $this->jsonError('Please login to continue.', 401);
            }
            $this->redirect('/login?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireAuth();
        $user = $this->getCurrentUser();
        if (!$user || !in_array($user['role'], ['admin', 'staff'])) {
            $this->redirect('/');
        }
    }

    protected function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    // ──────────────────────────────────────────
    // Flash Messages
    // ──────────────────────────────────────────

    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'][$type] = $message;
    }

    protected function getFlash(): array
    {
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flash;
    }

    // ──────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────

    protected function isAjax(): bool
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    protected function getInput(string $key, mixed $default = null): mixed
    {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }

    protected function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    protected function logError(\Throwable $e): void
    {
        error_log(
            '[' . date('Y-m-d H:i:s') . '] ' .
            get_class($e) . ': ' . $e->getMessage() .
            ' in ' . $e->getFile() . ':' . $e->getLine()
        );
    }
}
