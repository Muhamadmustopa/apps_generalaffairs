
<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<?php require_once __DIR__ . '/../helpers.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GA CRUD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { background:#f6f8fb; }
    .sidebar { min-height:100vh; }
    .nav-link.active { background:#0d6efd; color:#fff !important; }
    .card-kpi { border:0; border-radius:1rem; box-shadow:0 10px 25px rgba(0,0,0,.05); }
    .table thead th { white-space: nowrap; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="<?php echo BASE_URL; ?>dashboard.php"><img src="<?php echo BASE_URL; ?>assets/img/map-log.png" alt="Logo" width="175" height="40" class="me-2"><i class="bi bi-wide-connected me-2"></i>General Affair - MAP</a>
    <div class="d-flex align-items-center gap-3 ms-auto">
      <span class="small d-none d-md-inline text-white">Halo, <?php echo e($_SESSION['user']['full_name'] ?? ''); ?> (<?php echo e($_SESSION['user']['role'] ?? ''); ?>)</span>
      <a class="btn btn-outline-danger btn-sm text-white" href="<?php echo BASE_URL; ?>logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
    </div>
  </div>
</nav>
<div class="container-fluid">
  <div class="row">
    <aside class="col-12 col-md-3 col-lg-2 bg-white sidebar border-end p-0">
      <div class="list-group list-group-flush">
        <a class="list-group-item list-group-item-action <?php echo active('dashboard.php'); ?>" href="<?php echo BASE_URL; ?>/dashboard.php">
          <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
       <a class="list-group-item list-group-item-action <?php echo active('ac'); ?>" href="<?php echo BASE_URL; ?>modul/ac/index.php">
  <i class="bi bi-snow me-2"></i> Perawatan AC</a>
        </a>
        <a class="list-group-item list-group-item-action <?php echo active('kendaraan'); ?>" href="<?php echo BASE_URL; ?>modul/kendaraan/index.php">
          <i class="bi bi-car-front-fill me-2"></i> Perawatan Kendaraan
        </a>
        <a class="list-group-item list-group-item-action <?php echo active('permintaan'); ?>" href="<?php echo BASE_URL; ?>modul/permintaan/index.php">
          <i class="bi bi-bag-check me-2"></i> Permintaan Barang
        </a>
        <a class="list-group-item list-group-item-action <?php echo active('kebersihan'); ?>" href="<?= BASE_URL ?>modul/kebersihan/index.php"><i class="bi bi-brush me-2"></i> Kebersihan Area
</a>
        <a class="list-group-item list-group-item-action <?php echo active('furniture'); ?>" href="<?php echo BASE_URL; ?>modul/furniture/index.php">
          <i class="bi bi-screwdriver me-2"></i> Perawatan Furniture/Elektronik
        </a>
      <!-- Peminjaman -->
    <a class="list-group-item list-group-item-action <?php echo active('peminjaman'); ?>" 
   data-bs-toggle="collapse" href="#menuPeminjaman" role="button" 
   aria-expanded="false" aria-controls="menuPeminjaman">
   <i class="bi bi-calendar-check me-2"></i> Peminjaman
    </a>
  <div class="collapse ps-3 <?php echo active('mobil') || active('mobil') ? 'show' : ''; ?>" id="menuPeminjaman">
  <a class="list-group-item list-group-item-action <?php echo active('mobil'); ?>" 
   href="<?php echo BASE_URL; ?>modul/peminjaman/mobil/index.php">
   <i class="bi bi-car-front-fill me-2"></i> Peminjaman Mobil
  </a>
  <a class="list-group-item list-group-item-action <?php echo active('ruangan'); ?>" 
     href="<?php echo BASE_URL; ?>modul/peminjaman/ruangan/index.php">
     <i class="bi bi-building-check me-2"></i> Ruangan Meeting
    </a>
    </div>  
        <a class="list-group-item list-group-item-action <?php echo active('laporan'); ?>" href="<?php echo BASE_URL; ?>laporan.php">
          <i class="bi bi-journal-text me-2"></i> Laporan
        </a>
        <?php if (is_admin()): ?>
        <a class="list-group-item list-group-item-action <?php echo active('users'); ?>" href="<?php echo BASE_URL; ?>modul/users/index.php">
          <i class="bi bi-people me-2"></i> Kelola Users
        </a>
        <?php endif; ?>
      </div>
    </aside>
    <main class="col-12 col-md-9 col-lg-10 p-4">
