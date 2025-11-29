<?php
require 'function.php';
if (!is_logged_in()) {
    header("Location: login.php"); exit;
}

$limit = 5;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Menghitung total kategori
$total = query("SELECT COUNT(*) AS total FROM kategori")[0]['total'];
$totalPage = ceil($total / $limit);

// Mengambil data sesuai limit
$kategori = query("SELECT * FROM kategori ORDER BY tanggal_input DESC LIMIT $start, $limit");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8"><title>Kategori - SIMBS</title>
  <link rel="stylesheet" href="dist/css/adminlte.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">

<style>
body {
    background: #ffe6f2 !important; 
}

.btn-pink {
    background: #ff0077ff !important;
    border: #ff44c1ff !important;
    color: #fff !important;
}
.btn-pink:hover {
    background:#ff5fae !important;
}

.btn-pink-soft {
    background: #fa76b4ff !important;
    border: #fa76b4ff !important;
    color: #fff !important;
}
.btn-pink-soft:hover {
    background:#ff9cc9 !important;
}

.pagination-container {
    text-align:center;
    margin:20px 0;
}
.pagination-custom {
    display:inline-flex;
    list-style:none;
    padding:0;
}
.pagination-custom li { margin:0 3px; }
.pagination-custom a {
    padding:8px 14px;
    border:1px solid #ccc;
    border-radius:4px;
    color:#333;
    text-decoration:none;
}
.pagination-custom .active a {
    background:#ff347f !important;
    border-color:#ff347f !important;
    color:#fff !important;
}
</style>

</head>
<body>

<?php @include 'navbar_sidebar_stub.php'; ?>

<div class="container mt-4">
  <h3>Data Kategori</h3>

  <a href="tambah_kategori.php" class="btn btn-pink mb-3">Tambah Kategori</a>

  <table class="table table-striped bg-white">
    <tr><th>No.</th><th>Nama Kategori</th><th>Tanggal Input</th><th>Aksi</th></tr>
    <?php $no=($page-1)*$limit+1; foreach($kategori as $k): ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($k['nama_kategori']); ?></td>
        <td><?= $k['tanggal_input']; ?></td>
        <td>
          <a href="ubah_kategori.php?id=<?= $k['id_kategori']; ?>" 
             class="btn btn-sm btn-pink-soft">Edit</a>

          <a href="hapus_kategori.php?id=<?= $k['id_kategori']; ?>" 
             onclick="return confirm('Hapus kategori?');" 
             class="btn btn-sm btn-pink">Hapus</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>

  <!-- Pagination -->
  <div class="pagination-container">
      <ul class="pagination-custom">
          <li><a href="?page=<?= max(1, $page - 1) ?>">«</a></li>
          <?php for ($i = 1; $i <= $totalPage; $i++): ?>
              <li class="<?= ($i == $page ? 'active' : '') ?>">
                  <a href="?page=<?= $i ?>"><?= $i ?></a>
              </li>
          <?php endfor; ?>
          <li><a href="?page=<?= min($totalPage, $page + 1) ?>">»</a></li>
      </ul>
  </div>

</div>

</body>
</html>