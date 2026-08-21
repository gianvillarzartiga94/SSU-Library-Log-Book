<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
start_secure_session();
if (!empty($_SESSION['authenticated'])) {
    header('Location: admin.php');
    exit;
}
$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
$token = csrf_token();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Staff Login — Library Logbook</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
  <main class="login-view">
    <a class="login-brand" href="../index.php">SSU Library</a>
    <div class="login-card">
      <p class="eyebrow">Staff access only</p>
      <h1>Welcome back</h1>
      <p>Log in to view the Library Room Logbook.</p>
      <?php if ($error): ?><p class="login-error"><?= e($error) ?></p><?php endif; ?>
      <form method="post" action="authenticate.php">
        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
        <label>Username or email<input required name="identity" type="text" autocomplete="username" placeholder="Enter your username"></label>
        <label>Password<input required name="password" type="password" autocomplete="current-password" placeholder="Enter your password"></label>
        <button class="primary" type="submit">Login <i class="fa-solid fa-arrow-right"></i></button>
      </form>
      <a href="../index.php">Back to student logbook</a>
    </div>
  </main>
</body>
</html>
