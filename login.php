<?php
require 'function.php';
if (is_logged_in()) {
    header("Location: index.php");
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = login_user($_POST);
    if ($res === true) {
        header("Location: index.php");
        exit;
    } elseif ($res === "nouser") {
        $err = "Username/email tidak ditemukan";
    } elseif ($res === "wrongpass") {
        $err = "Password salah";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8"><title>Login - SIMBS</title>
  <link rel="stylesheet" href="dist/css/adminlte.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">

<style>
body { background: #ffebf7ff; }
.card { border-radius: 10px; box-shadow: 0 3px 10px rgba(255, 175, 193, 1); }
h3 { font-weight: 600; }
.nav-link:hover, .nav-link.active {
    background: #fd5794ff !important;
    color: white !important;
}
.btn-primary { background: #fd5794ff !important; border-color: #fd5794ff !important; }
</style>

</head>
<body class="hold-transition login-page">
  <div class="login-box" style="margin-top:70px;">
    <div class="card card-outline card-primary">
      <div class="card-header text-center"><a class="h1">♡ SIMBS ♡</a></div>
      <div class="card-body">
        <p class="login-box-msg">★ Sign In To Start Your Session ★</p>
        <?php if ($err): ?>
          <div class="alert alert-danger"><?= $err ?></div>
        <?php endif; ?>
        <form method="post" action="">
          <div class="mb-3">
            <input name="username" class="form-control" placeholder="Username atau Email" required>
          </div>
          <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
          </div>
          <div class="row">
            <div class="col-6"><button type="submit" class="btn btn-primary">Sign In</button></div>
            <div class="col-6 text-end"><a href="register.php">Register</a></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>