<?php
require 'function.php';
if (!is_logged_in()) { header("Location: login.php"); exit; }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kat = query("SELECT * FROM kategori WHERE id_kategori = $id");
if (!$kat) { header("Location: halaman_kategori.php"); exit; }
$kat = $kat[0];

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (ubah_kategori($_POST) > 0) {
        header("Location: halaman_kategori.php"); exit;
    } else $msg = 'Tidak ada perubahan atau gagal';
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Ubah Kategori</title>

<!-- BOOTSTRAP -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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
<body>

<div class="container mt-4">
  <div class="card p-4">

    <h3 class="mb-3">Ubah Kategori</h3>

    <?php if ($msg): ?>
      <div class="alert alert-danger"><?= $msg ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="id_kategori" value="<?= $kat['id_kategori'] ?>">

      <div class="mb-3">
        <label class="form-label">Nama Kategori</label>
        <input name="nama_kategori" class="form-control" 
               value="<?= htmlspecialchars($kat['nama_kategori']) ?>" required>
      </div>

      <button class="btn btn-primary">Simpan</button>
      <a href="halaman_kategori.php" class="btn btn-secondary">Batal</a>

    </form>

  </div>
</div>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html> 