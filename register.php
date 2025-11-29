<?php
require 'function.php';
if (is_logged_in()) {
    header("Location: index.php");
    exit;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res = register_user($_POST);
    if ($res === "exist") {
        $msg = "Username atau email sudah terdaftar.";
    } elseif ($res === "short") {
        $msg = "Password harus minimal 8 karakter.";
    } elseif ($res > 0) {
        header("Location: login.php");
        exit;
    } else {
        $msg = "Gagal mendaftar. Coba lagi.";
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8"><title>Register - SIMBS</title>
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
<body class="hold-transition register-page">
  <div class="register-box" style="margin-top:40px;">
    <div class="card card-outline card-primary">
      <div class="card-header text-center"><a class="h1">♡ SIMBS ♡</a></div>
      <div class="card-body">
        <p class="login-box-msg">★ Register a new membership ★</p>
        <?php if ($msg): ?><div class="alert alert-warning"><?= $msg ?></div><?php endif; ?>
        <form method="post" action="">
          <div class="mb-3">
            <input name="username" class="form-control" placeholder="Username" required>
          </div>
          <div class="mb-3">
            <input name="email" type="email" class="form-control" placeholder="Email" required>
          </div>
          <div class="mb-3">
            <input name="password" type="password" class="form-control" placeholder="Password (min 8)" required>
          </div>
          <div class="row">
            <div class="col-12"><button type="submit" class="btn btn-primary">Register</button></div>
          </div>
        </form>
        <a href="login.php" class="text-center">I already have a membership</a>
      </div>
    </div>
  </div>
</body>
</html>