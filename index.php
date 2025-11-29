<?php
require 'function.php';

// redirect ke login jika belum login
if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}

// PAGINATION
$limit = 5; // max 5 buku per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$total_buku_data = query("SELECT COUNT(*) AS total FROM buku")[0]['total'];
$total_pages = ceil($total_buku_data / $limit);

$buku = query("SELECT b.*, k.nama_kategori 
               FROM buku b 
               LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
               ORDER BY b.tanggal_input DESC
               LIMIT $start, $limit");

if (isset($_GET['keyword'])) {
    $kw = mysqli_real_escape_string($conn, $_GET['keyword']);
    $buku = query("SELECT b.*, k.nama_kategori FROM buku b LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
        WHERE b.id_buku LIKE '%$kw%' OR b.judul LIKE '%$kw%' OR b.penulis LIKE '%$kw%' OR k.nama_kategori LIKE '%$kw%'
        ORDER BY b.tanggal_input DESC");
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>SIMBS - Sistem Informasi Manajemen Buku Sederhana</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="dist/css/adminlte.min.css" />

  <style>
.navbar, .app-header { background: #ffd7e6 !important; }
.app-sidebar { background: #ffe6ef !important; }

.nav-link, .brand-text { color: #8a2c55 !important; }

.nav-link:hover, .nav-link.active {
    background: #fd5794ff !important;
    color: white !important;
}


.btn-primary { background: #fd5794ff !important; border-color: #fd5794ff !important; }
.btn-danger { background: #ff0040ff !important; border-color: #ff0040ff !important; }
.btn-success { background: #fd5794ff !important; border-color: #fd5794ff !important; }

.page-item.active .page-link { background: #fd5794ff !important; border-color: #fd5794ff !important; }
</style>
  
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
  <div class="app-wrapper">
    <!-- Header -->
    <nav class="app-header navbar navbar-expand bg-body">
      <div class="container-fluid">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a>
          </li>
          <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Home</a></li>
        </ul>

        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" data-widget="navbar-search" href="#" role="button"><i class="bi bi-search"></i></a>
          </li>
          <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
              <img src="dist/assets/img/elit.jpeg" class="user-image rounded-circle shadow" alt="User Image" />
              
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
              <li class="user-header text-bg-primary">
                <img src="dist/assets/img/elit.jpeg" class="rounded-circle shadow" alt="User Image" />
                <p>
                  <?=htmlspecialchars($_SESSION['user']['username'])?> - User
                  <small>Member since <?=date('Y')?></small>
                </p>
              </li>
              <li class="user-footer">
                <a href="logout.php" class="btn btn-default btn-flat float-end">Sign out</a>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
      <div class="sidebar-brand">
        <a href="index.php" class="brand-link">
          <img src="dist/assets/img/sonny2.jpeg" alt="Logo" class="brand-image opacity-75 shadow" />
          <span class="brand-text fw-light">🅢 🅘 🅜 🅑 🅢</span>
        </a>
      </div>
      <div class="sidebar-wrapper">
        <nav class="mt-2">
          <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" id="navigation">
            <li class="nav-item menu-open">
              <a href="#" class="nav-link active">
                <i class="nav-icon bi bi-speedometer"></i>
                <p>Data Master <i class="nav-arrow bi bi-chevron-right"></i></p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="index.php" class="nav-link active"><i class="nav-icon bi bi-circle"></i><p>Data Buku</p></a>
                </li>
                <li class="nav-item">
                  <a href="halaman_kategori.php" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Data Kategori</p></a>
                </li>
              </ul>
            </li>
            <li class="nav-header">AUTENTIKASI</li>
            <li class="nav-item">
              <a href="logout.php" class="nav-link"><i class="nav-icon bi bi-box-arrow-right"></i><p>Sign Out</p></a>
            </li>
          </ul>
        </nav>
      </div>
    </aside>

    <!-- MAIN -->
    <main class="app-main">
      <div class="app-content-header">
        <div class="container-fluid">
          <div class="row">
            <div class="col-sm-6">
              <h3 class="mb-3">Data Buku</h3>
              <a href="tambah_buku.php"><button class="btn-sm btn btn-primary">Tambah Buku</button></a>
            </div>
            <div class="col-sm-6 d-flex flex-column align-items-end">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Buku</li>
              </ol>
              <form class="mt-2">
                <div class="input-group">
                  <input type="text" class="form-control" name="keyword" placeholder="Cari buku..." />
                  <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <div class="app-content">
        <div class="container-fluid">
          <div class="row">
            <div class="col">
              <table class="table table-striped table-hover">
                <tr>
                  <th>No.</th>
                  <th>ID Buku</th>
                  <th>Judul</th>
                  <th>Penulis</th>
                  <th>Gambar</th>
                  <th>Tanggal Input</th>
                  <th>Kategori</th>
                  <th>Aksi</th>
                </tr>
                <?php $no = $start + 1; foreach ($buku as $b): ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $b['id_buku']; ?></td>
                  <td><?= htmlspecialchars($b['judul']); ?></td>
                  <td><?= htmlspecialchars($b['penulis']); ?></td>
                  <td>
                    <?php if ($b['gambar']): ?>
                      <img src="dist/assets/img/<?= htmlspecialchars($b['gambar']); ?>" width="100" alt="gambar">
                    <?php else: ?>
                      -
                    <?php endif; ?>
                  </td>
                  <td><?= $b['tanggal_input']; ?></td>
                  <td><?= htmlspecialchars($b['nama_kategori']); ?></td>
                  <td>
                    <a href="ubah_buku.php?id=<?= $b['id_buku']; ?>" class="btn-sm btn-success btn">Edit</a>
                    <a href="hapus_buku.php?id=<?= $b['id_buku']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?');" class="btn-sm btn-danger btn">Hapus</a>
                  </td>
                </tr>
                <?php endforeach; ?>
              </table>

              <!--PAGINATION-->
              <nav>
                <ul class="pagination">
                  <?php if ($page > 1): ?>
                  <li class="page-item">
                    <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
                  </li>
                  <?php endif; ?>

                  <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                  <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                  </li>
                  <?php endfor; ?>

                  <?php if ($page < $total_pages): ?>
                  <li class="page-item">
                    <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                  </li>
                  <?php endif; ?>
                </ul>
              </nav>

            </div>
          </div>
        </div>
      </div>
    </main>

    
    <footer class="app-footer">
      <div class="float-end d-none d-sm-inline"></div>
      <strong>Copyright | @elitsnm &copy; <?=date('Y')?> </strong>
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"></script>
  <script src="dist/js/adminlte.js"></script>
</body>
</html>