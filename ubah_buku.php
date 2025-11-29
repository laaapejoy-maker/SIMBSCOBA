<?php
require 'function.php';
if (!is_logged_in()) { header("Location: login.php"); exit; }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$row = query("SELECT * FROM buku WHERE id_buku = $id");
if (!$row) { header("Location: index.php"); exit; }
$row = $row[0];

$kategori = query("SELECT * FROM kategori ORDER BY nama_kategori ASC");
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_POST['id_buku'] = $id;
    $res = ubah_buku($_POST);
    if ($res > 0) {
        header("Location: index.php"); exit;
    } elseif ($res === -1) {
        $msg = "Error upload gambar (format/ukuran).";
    } else {
        $msg = "Tidak ada perubahan atau gagal.";
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Ubah Buku</title>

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
    <h3 class="mb-3">Ubah Buku</h3>

    <?php if ($msg): ?>
      <div class="alert alert-danger"><?= $msg ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

      <div class="mb-3">
        <label class="form-label">Judul</label>
        <input name="judul" class="form-control" value="<?=htmlspecialchars($row['judul']);?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Penulis</label>
        <input name="penulis" class="form-control" value="<?=htmlspecialchars($row['penulis']);?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="id_kategori" class="form-control" required>
          <?php foreach($kategori as $k): ?>
            <option value="<?=$k['id_kategori'];?>" 
              <?= $k['id_kategori']==$row['id_kategori'] ? 'selected' : '' ?>>
              <?=htmlspecialchars($k['nama_kategori']);?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Gambar saat ini</label><br>
        <?php if ($row['gambar']): ?>
          <img src="dist/assets/img/<?=htmlspecialchars($row['gambar']);?>" width="150" class="img-preview mb-2">
        <?php else: ?>
          <p class="text-muted">Belum ada gambar.</p>
        <?php endif; ?>
      </div>

      <div class="mb-3">
        <label class="form-label">Ganti Gambar (opsional)</label>
        <input type="file" name="gambar" class="form-control">
      </div>

      <button class="btn btn-primary">Simpan</button>
      <a href="index.php" class="btn btn-secondary">Batal</a>

    </form>
  </div>
</div>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>