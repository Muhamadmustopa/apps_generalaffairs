<?php 
require_once 'auth.php'; 
require_once 'config/db.php'; 
include 'layout/header.php'; 

// Ambil filter dari GET
$startDate = $_GET['start_date'] ?? '';
$endDate   = $_GET['end_date'] ?? '';
$status    = $_GET['status'] ?? '';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Laporan monitoring</h4>
</div>

<!-- Filter Form -->
<form method="get" class="row g-2 mb-3">
  <div class="col-md-3">
    <label class="form-label">Mulai dari</label>
    <input type="date" name="start_date" value="<?= $startDate ?>" class="form-control">
  </div>
  <div class="col-md-3">
    <label class="form-label">Sampai</label>
    <input type="date" name="end_date" value="<?= $endDate ?>" class="form-control">
  </div>
  <div class="col-md-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
      <option value="">-- Semua --</option>
      <option value="Selesai" <?= $status=='Selesai'?'selected':'' ?>>Selesai</option>
      <option value="Belum" <?= $status=='Belum'?'selected':'' ?>>Belum</option>
      <option value="On process" <?= $status=='On Process'?'selected':'' ?>>On Process</option>
    </select>
  </div>
  <div class="col-md-3 d-flex align-items-end gap-2">
    <button class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
    <button type="button" class="btn btn-outline-success" onclick="window.location='export_excel.php'">
      <i class="bi bi-file-earmark-excel me-1"></i>Export
    </button>
    <button type="button" class="btn btn-outline-primary" onclick="window.print()">
      <i class="bi bi-printer me-1"></i> Cetak
    </button>
  </div>
</form>

<!-- Nav Tabs -->
<ul class="nav nav-tabs" role="tablist">
  <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab1" type="button">Perawatan AC</button></li>
  <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab2" type="button">Perawatan Kendaraan</button></li>
  <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab3" type="button">Permintaan Barang</button></li>
  <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab4" type="button">Kebersihan Area</button></li>
  <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab5" type="button">Furniture/Elektronik</button></li>
  <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab6" type="button">Mobil</button></li>
  <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab7" type="button">Ruangan</button></li>
</ul>

<div class="tab-content border border-top-0 p-3 bg-white rounded-bottom shadow-sm">

  <!-- Tab 1 Perawatan AC -->
  <div class="tab-pane fade show active" id="tab1">
    <?php
    $where = [];
    if($startDate && $endDate) $where[] = "tanggal BETWEEN '$startDate' AND '$endDate'";
    if($status) $where[] = "status='$status'";
    $res = $conn->query("SELECT * FROM perawatan_ac ".($where? "WHERE ".implode(" AND ", $where) : "")." ORDER BY tanggal DESC");
    ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-light"><tr><th>No</th><th>Nama AC</th><th>Tanggal</th><th>Lokasi</th><th>Status</th><th>Petugas</th><th>Keterangan</th></tr></thead>
        <tbody><?php $no=1; while($r=$res->fetch_assoc()): ?>
          <tr>
            <td><?= $no++;?></td><td><?= e($r['nama_ac']);?></td><td><?= e($r['tanggal']);?></td>
            <td><?= e($r['divisi']);?></td><td><?= e($r['status']);?></td>
            <td><?= e($r['petugas']);?></td><td><?= e($r['keterangan']);?></td>
          </tr><?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Tab 2 Perawatan Kendaraan -->
  <div class="tab-pane fade" id="tab2">
    <?php
    $where = [];
    if($startDate && $endDate) $where[] = "tanggal_service BETWEEN '$startDate' AND '$endDate'";
    if($status) $where[] = "status='$status'";
    $res = $conn->query("SELECT * FROM perawatan_kendaraan ".($where? "WHERE ".implode(" AND ", $where) : "")." ORDER BY tanggal_service DESC");
    ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-light"><tr><th>No</th><th>Nama Kendaraan</th><th>No. Polisi</th><th>Tgl Service</th><th>Biaya</th><th>Kilometer</th><th>Petugas</th><th>Keterangan</th></tr></thead>
        <tbody><?php $no=1; while($r=$res->fetch_assoc()): ?>
          <tr>
            <td><?= $no++;?></td><td><?= e($r['nama_kendaraan']);?></td><td><?= e($r['no_polisi']);?></td>
            <td><?= e($r['tanggal_service']);?></td><td><?= number_format($r['biaya_service'],0,',','.');?></td>
            <td><?= e($r['kilometer']);?></td><td><?= e($r['petugas']);?></td><td><?= e($r['keterangan']);?></td>
          </tr><?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Tab 3 Permintaan Barang -->
  <div class="tab-pane fade" id="tab3">
    <?php
    $where = [];
    if($startDate && $endDate) $where[] = "tanggal BETWEEN '$startDate' AND '$endDate'";
    $res = $conn->query("SELECT * FROM permintaan_barang ".($where? "WHERE ".implode(" AND ", $where) : "")." ORDER BY tanggal DESC");
    ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-light"><tr><th>No</th><th>Pemohon</th><th>Permintaan</th><th>Jumlah</th><th>Biaya</th><th>Tanggal</th><th>Keterangan</th></tr></thead>
        <tbody><?php $no=1; while($r=$res->fetch_assoc()): ?>
          <tr>
            <td><?= $no++;?></td><td><?= e($r['pemohon']);?></td><td><?= e($r['permintaan_barang']);?></td>
            <td><?= e($r['jumlah']);?></td><td><?= e($r['biaya']);?></td>
            <td><?= e($r['tanggal']);?></td><td><?= e($r['keterangan']);?></td>
          </tr><?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Tab 4 Kebersihan Area -->
  <div class="tab-pane fade" id="tab4">
    <?php
    $where = [];
    if($startDate && $endDate) $where[] = "tanggal BETWEEN '$startDate' AND '$endDate'";
    $res = $conn->query("SELECT * FROM kebersihan_area ".($where? "WHERE ".implode(" AND ", $where) : "")." ORDER BY tanggal DESC");
    ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-light"><tr><th>No</th><th>Lokasi</th><th>Tanggal</th><th>Petugas</th><th>Keterangan</th></tr></thead>
        <tbody><?php $no=1; while($r=$res->fetch_assoc()): ?>
          <tr>
            <td><?= $no++;?></td><td><?= e($r['lokasi']);?></td>
            <td><?= e($r['tanggal']);?></td><td><?= e($r['petugas']);?></td>
            <td><?= e($r['keterangan']);?></td>
          </tr><?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Tab 5 Furniture/Elektronik -->
  <div class="tab-pane fade" id="tab5">
    <?php
    $where = [];
    if($startDate && $endDate) $where[] = "tanggal_perbaikan BETWEEN '$startDate' AND '$endDate'";
    if($status) $where[] = "status='$status'";
    $res = $conn->query("SELECT * FROM perawatan_furniture ".($where? "WHERE ".implode(" AND ", $where) : "")." ORDER BY tanggal_perbaikan DESC");
    ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-light"><tr><th>No</th><th>Nama Barang</th><th>Tgl Perbaikan</th><th>Biaya</th><th>Petugas</th><th>Keterangan</th></tr></thead>
        <tbody><?php $no=1; while($r=$res->fetch_assoc()): ?>
          <tr>
            <td><?= $no++;?></td><td><?= e($r['nama_barang']);?></td>
            <td><?= e($r['tanggal_perbaikan']);?></td><td><?= number_format($r['biaya_service'],0,',','.');?></td>
            <td><?= e($r['petugas']);?></td><td><?= e($r['keterangan']);?></td>
          </tr><?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Tab 6 Mobil -->
  <div class="tab-pane fade" id="tab6">
    <?php
    $where = [];
    if($startDate && $endDate) $where[] = "tanggal_pinjam BETWEEN '$startDate' AND '$endDate'";
    $res = $conn->query("SELECT * FROM mobil ".($where? "WHERE ".implode(" AND ", $where) : "")." ORDER BY id DESC");
    ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-light"><tr><th>No</th><th>Tanggal</th><th>Nama</th><th>No. Polisi</th><th>Divisi</th><th>Driver</th><th>Keterangan</th></tr></thead>
        <tbody><?php $no=1; while($r=$res->fetch_assoc()): ?>
          <tr>
            <td><?= $no++;?></td>
            <td><?= e($r['tanggal_pinjam']);?></td>
            <td><?= e($r['nama_pemohon']);?></td>
            <td><?= e($r['no_polisi']);?></td>
            <td><?= e($r['divisi']);?></td>
            <td><?= e($r['driver']);?></td>
            <td><?= e($r['keterangan']);?></td>
          </tr><?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Tab 7 Ruangan -->
  <div class="tab-pane fade" id="tab7">
    <?php
    $where = [];
    if($startDate && $endDate) $where[] = "tanggal BETWEEN '$startDate' AND '$endDate'";
    $res = $conn->query("SELECT * FROM ruangan ".($where? "WHERE ".implode(" AND ", $where) : "")." ORDER BY id DESC");
    ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-light"><tr><th>No</th><th>Nama Peminjam</th><th>Tanggal</th><th>Jam</th><th>jam_selesai</th><th>Divisi</th><th>Ruangan</th><th>Keperluan</th></tr></thead>
        <tbody><?php $no=1; while($r=$res->fetch_assoc()): ?>
          <tr>
            <td><?= $no++;?></td><td><?= e($r['nama_peminjam']);?></td>
            <td><?= e($r['tanggal']);?></td>
            <td><?= e($r['jam']);?></td>
            <td><?= e($r['jam_selesai']);?></td>
            <td><?= e($r['divisi']);?></td>
            <td><?= e($r['ruangan']);?></td>
            <td><?= e($r['keperluan']);?></td>
          </tr><?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<style>
@media print {
  nav, .sidebar, .btn, .nav-tabs, form { display: none !important; }
  main, .tab-content { margin: 0; padding: 0; width: 100%; }
  body { background: #fff; }
}
</style>

<?php include 'layout/footer.php'; ?>
