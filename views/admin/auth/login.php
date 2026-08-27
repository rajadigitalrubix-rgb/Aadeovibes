<?php
/**
 * Admin Login View
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->escape($pageTitle ?? 'Admin Login') ?> — Aadeo Vibes</title>
    <link rel="icon" type="image/x-icon" href="/assets/img/favicon.ico">
    <link rel="stylesheet" href="/assets/css/design-system.css">
    <style>
        body {
            background-color: var(--color-gray-100);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .admin-login-card {
            background: var(--color-white);
            padding: var(--space-8);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            width: 100%;
            max-width: 400px;
        }
        .admin-logo {
            text-align: center;
            font-family: var(--font-heading);
            font-size: var(--text-2xl);
            font-weight: var(--weight-bold);
            color: var(--color-charcoal);
            margin-bottom: var(--space-6);
        }
        .admin-logo span { color: var(--color-cta); }
    </style>
</head>
<body>

<div class="admin-login-card">
    <div class="admin-logo">Aadeo <span>Admin</span></div>

    <?php if (!empty($flash['error'])): ?>
        <div class="alert alert--error" style="margin-bottom: var(--space-6);">
            <?= htmlspecialchars($flash['error']) ?>
        </div>
    <?php endif; ?>

    <form action="/admin/login" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        
        <div class="form-group" style="margin-bottom: var(--space-4);">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" id="email" name="email" class="form-input" required autofocus>
        </div>
        
        <div class="form-group" style="margin-bottom: var(--space-6);">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password" class="form-input" required>
        </div>
        
        <button type="submit" class="btn btn--primary btn--full">Sign In to Dashboard</button>
    </form>
    
    <div style="text-align: center; margin-top: var(--space-6);">
        <a href="/" style="font-size: var(--text-sm); color: var(--color-gray-500); text-decoration: none;">← Return to Store</a>
    </div>
</div>

</body>
</html>
