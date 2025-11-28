<?php
// Simple login page for MotorBekas
session_start();
require_once __DIR__ . '/koneksi.php';

// Hardcoded credentials for now — change to real auth later
$valid_user = 'admin';
$valid_pass = 'admin';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $user = isset($_POST['username']) ? trim($_POST['username']) : '';
    $pass = isset($_POST['password']) ? trim($_POST['password']) : '';
    if ($user === $valid_user && $pass === $valid_pass) {
        // login success
        $_SESSION['user'] = $user;
        header('Location: inputdata.php');
        exit;
    } else {
        $err = 'Login gagal — username atau password salah.';
    }
}
?><!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login - MotorBekas</title>
  <link rel="stylesheet" href="assets/style.css">
  <style>
    /* Semi-transparent login card with soft glow and backdrop blur */
    .login-wrap{
      max-width:420px;
      margin:80px auto;
      padding:24px;
      background: rgba(255,255,255,0.80);
      border-radius:12px;
      box-shadow: 0 12px 40px rgba(30,136,229,0.10), inset 0 1px 0 rgba(255,255,255,0.6);
      border: 1px solid rgba(255,255,255,0.35);
      backdrop-filter: blur(6px) saturate(1.05);
      -webkit-backdrop-filter: blur(6px) saturate(1.05);
    }
    .login-wrap label{display:block;margin-bottom:6px;color:#000;font-weight:600}
    input[type=text],input[type=password]{width:100%;padding:8px;margin-bottom:12px;border-radius:8px;border:1px solid rgba(0,0,0,0.08);color:#111;background:rgba(255,255,255,0.92)}
    .login-actions{text-align:right}
    @media (max-width:640px){ .login-wrap{margin:32px 16px;padding:18px} }
  </style>
</head>
<body class="no-hscroll">
<?php include 'header.php'; ?>

<div class="container">
  <div class="login-wrap">
    <h2 style="margin-top:0">Login MotorBekas</h2>
    <?php if ($err): ?><p class="muted"><?php echo htmlspecialchars($err); ?></p><?php endif; ?>
    <form method="POST">
      <label>Username</label>
      <input type="text" name="username" required>
      <label>Password</label>
      <input type="password" name="password" required>
      <div class="login-actions">
        <button type="submit" name="login" class="btn btn-primary">Masuk</button>
      </div>
    </form>
    <p style="margin-top:12px" class="small muted">Default Login: <strong>admin/admin</strong></p>
  </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>