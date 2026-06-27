<?php
require_once 'config/session.php';
require_once 'config/app.php';
require_once 'includes/icons.php';

if (isLoggedIn()) {
    header('Location: ' . page_url('dashboard.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['demo'])) {
        demoLogin();
        header('Location: ' . page_url('dashboard.php'));
        exit;
    }
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (login($email, $password)) {
        header('Location: ' . page_url('dashboard.php'));
        exit;
    }
    $error = 'Invalid email or password. Try admin@educore.app / admin123';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In — EduCore</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="assets/css/app.css">
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%236366f1'/><path d='M8 20 L16 10 L24 20' fill='none' stroke='white' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'/><rect x='11' y='20' width='10' height='5' rx='1' fill='white' opacity='0.7'/></svg>">
</head>
<body>
<div class="login-page">
  <div class="login-card">
    <div class="login-logo">
      <div class="logo-mark"><?= icon('book-open', 22) ?></div>
      <h1>Edu<span style="color:var(--accent-light)">Core</span></h1>
      <p>School & College Management System</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-red" style="margin-bottom:16px">
        <?= icon('alert', 16) ?>
        <p><?= htmlspecialchars($error) ?></p>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="input-float">
        <input type="email" name="email" id="email" placeholder=" "
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" autocomplete="email" required>
        <label for="email">Email address</label>
      </div>
      <div class="input-float">
        <input type="password" name="password" id="password" placeholder=" " autocomplete="current-password" required>
        <label for="password">Password</label>
      </div>
      <button type="submit" class="btn btn-primary w-full" style="justify-content:center;height:44px;font-size:14px;margin-top:6px">
        <?= icon('zap', 15) ?> Sign In
      </button>
    </form>

    <div class="login-divider">or</div>

    <form method="POST" action="">
      <input type="hidden" name="demo" value="1">
      <button type="submit" class="demo-btn">
        <?= icon('eye', 15) ?> Launch Demo — no account needed
      </button>
    </form>

    <p style="text-align:center;margin-top:20px;font-size:12px;color:var(--text-3)">
      Demo: <strong style="color:var(--text-2)">admin@educore.app</strong> &nbsp;/&nbsp; <strong style="color:var(--text-2)">admin123</strong>
    </p>
  </div>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>
