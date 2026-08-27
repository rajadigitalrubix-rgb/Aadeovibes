# Security — Aadeo Vibes

## Security Architecture Overview

Every layer of this application enforces security. Security is never delegated to a single layer.

---

## Authentication

- Passwords hashed with `password_hash($password, PASSWORD_BCRYPT, ['cost' => 12])`
- Passwords verified with `password_verify()`
- Never store plain-text passwords
- Never log passwords
- Session regenerated on login: `session_regenerate_id(true)`
- Session destroyed on logout: `session_destroy()`
- Remember-me tokens: random 64-byte hex, hashed before storage

---

## Sessions

- Session name: non-default (configured in `config/app.php`)
- Cookie settings:
  ```php
  session_set_cookie_params([
      'lifetime' => 0,
      'path'     => '/',
      'domain'   => 'aadeo.digitalrubix.site',
      'secure'   => true,
      'httponly' => true,
      'samesite' => 'Strict'
  ]);
  ```

---

## CSRF Protection

- All state-changing forms (POST, PUT, DELETE) include a CSRF token
- Token generated per session: `bin2hex(random_bytes(32))`
- Token validated server-side before any action is taken
- Token stored in session, compared against form submission
- AJAX requests must include CSRF token in headers

---

## SQL Injection

- **PDO prepared statements exclusively** — zero string concatenation with user input
- Example pattern:
  ```php
  $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
  $stmt->execute([$id]);
  ```
- Never use `mysql_*` functions
- Never concatenate `$_GET` or `$_POST` directly into SQL

---

## XSS Protection

- All output escaped with `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')`
- Helper: `Security::escape($value)` used in all views
- Content Security Policy header set via `.htaccess`
- Rich text fields (product descriptions): sanitized with allowlist before storage

---

## Authorization

- Role-based access control enforced server-side
- Admin routes protected by `AdminMiddleware` — checks role in database, not just session flag
- Customer-specific data (orders, addresses, wishlist) checked: `if ($order->user_id !== $currentUser->id)`
- Never trust `user_id` from the browser — always use session
- Permissions checked in service layer — not just UI hiding

---

## File Uploads

- Allowed MIME types: `image/jpeg`, `image/png`, `image/webp`
- MIME validated server-side using `finfo_file()` — not by extension
- Max file size: 5MB
- Files renamed with UUID: `uuid4() . '.webp'` — never use original filename
- Files stored outside web root OR with blocked execution (`.htaccess`)
- Uploaded files served via controlled path, not direct user-supplied URL

---

## Input Validation

- All inputs validated server-side in `app/Validators/`
- Client-side validation is for UX only — never trusted for security
- Validate:
  - Type (string, int, email, URL)
  - Length (min/max)
  - Format (regex where needed)
  - Range (price > 0, quantity >= 1)
  - Allowed values (enums)

---

## Error Handling

- Users see generic error messages: "Something went wrong. Please try again."
- Detailed errors logged to `storage/logs/error.log`
- Stack traces never exposed in production
- PHP display errors: OFF in production
- Log errors: ON, log to file only

---

## Security Headers (via .htaccess)

```apache
Header always set X-Content-Type-Options "nosniff"
Header always set X-Frame-Options "SAMEORIGIN"
Header always set X-XSS-Protection "1; mode=block"
Header always set Referrer-Policy "strict-origin-when-cross-origin"
Header always set Permissions-Policy "camera=(), microphone=(), geolocation=()"
Header always set Content-Security-Policy "default-src 'self'; img-src 'self' data: blob:; font-src 'self' https://fonts.gstatic.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; script-src 'self';"
```

---

## Rate Limiting

- Login attempts: max 5 per 15 minutes per IP
- Registration: max 3 per hour per IP
- Password reset: max 3 per hour per email
- Coupon validation: max 10 per minute per user
- Contact/review forms: max 5 per hour per user

Implemented via database or file-based rate limit tracking.

---

## Payment Security

- Payment status NEVER accepted from the browser
- Server-side webhook verification using gateway signature
- Idempotency check: prevent duplicate payment processing
- All payment data stored encrypted or minimal (no card numbers stored)
- PCI DSS: never handle raw card data — use hosted payment pages

---

## API Security

- Internal API endpoints protected by CSRF or API tokens
- No public API without authentication
- Rate limiting on all API endpoints
- JSON output sanitized

---

## Secrets Management

- All secrets in `.env` file
- `.env` in `.gitignore` — NEVER committed
- `.env.example` contains placeholder values only
- Config loaded via `config/database.php` which reads `.env`
- Never echo `getenv()` values to the browser

---

## Dependency Security

- Minimize external dependencies
- Review any library before adding it
- No npm/node in production runtime
- Composer packages: audit with `composer audit`

---

## Audit Trail

- All admin actions logged to `audit_logs` table
- Stored: user_id, action, entity, old_value, new_value, ip_address
- Audit logs are append-only (no UPDATE or DELETE from application)

---

## Pre-Production Security Checklist

- [ ] PHP display_errors = Off
- [ ] Remove all debug output
- [ ] Verify CSRF on all forms
- [ ] Verify all admin routes are protected
- [ ] Verify file upload restrictions
- [ ] Verify security headers active
- [ ] Verify rate limiting active
- [ ] Run SQL injection test on inputs
- [ ] Run XSS test on all outputs
- [ ] Verify no secrets in repository
- [ ] Verify payment webhooks are verified
