<?php
// ==============================================
// Hospital TMS - Login Page
// ==============================================
require_once __DIR__ . '/includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) redirectByRole();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email && $password) {
        $result = login($email, $password);
        if ($result['success']) {
            redirectByRole();
        } else {
            $error = $result['message'];
        }
    } else {
        $error = 'Please enter your email and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MediTrack Hospital OS</title>
    <link rel="stylesheet" href="css/main.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>
<div class="login-page">
    <div class="login-bg"></div>

    <div class="login-card">
        <div class="login-logo">
            <div class="login-logo-icon" style="background:none;padding:0">
                <img src="assets/logo.png" alt="MediTrack Logo" style="width:54px;height:54px;object-fit:cover;border-radius:50%;filter:drop-shadow(0 0 8px rgba(45,212,191,0.5));border:2px solid rgba(45,212,191,0.35);">
            </div>
            <div>
                <div class="login-title">MediTrack</div>
                <div class="login-sub">Hospital OS</div>
            </div>
        </div>

        <h2 class="login-heading">Welcome back</h2>
        <p class="login-desc">Sign in to access your dashboard</p>

        <?php if ($error): ?>
        <div class="error-msg"><?= sanitize($error) ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'unauthorized'): ?>
        <div class="error-msg">You don't have permission to access that page.</div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control"
                       placeholder="you@hospital.com"
                       value="<?= sanitize($_POST['email'] ?? '') ?>"
                       required autocomplete="email">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="••••••••" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-primary w-full" style="justify-content:center;padding:12px;">
                Sign In
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
        </form>

        <div class="login-hint">
            <p><strong>Demo Accounts:</strong><br>
            Main Admin: <strong>admin@hospital.com</strong> / Admin@123<br>
            Dr. Rivera: <strong>dr.rivera@hospital.com</strong> / Doctor1@123<br>
            Dr. Chen: <strong>dr.chen@hospital.com</strong> / Doctor2@123<br>
            Nurse Maria: <strong>maria.santos@hospital.com</strong> / Nurse@123</p>
        </div>
    </div>
</div>
</body>
</html>