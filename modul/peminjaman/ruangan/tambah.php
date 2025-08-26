<?php 
require_once '../../../auth.php'; 
require_once '../../../config/db.php'; 
require_once '../../../helpers.php'; 

$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama        = trim($_POST['nama_peminjam'] ?? '');
  $tgl         = trim($_POST['tanggal'] ?? '');
  $jam_mulai   = trim($_POST['jam'] ?? '');
  $jam_selesai = trim($_POST['jam_selesai'] ?? '');
  $divisi      = trim($_POST['divisi'] ?? '');
  $ruang       = trim($_POST['ruangan'] ?? '');
  $kep         = trim($_POST['keperluan'] ?? '');

  $stmt = $conn->prepare("INSERT INTO ruangan 
    (nama_peminjam, tanggal, jam, jam_selesai, divisi, ruangan, keperluan) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sssssss", $nama, $tgl, $jam_mulai, $jam_selesai, $divisi, $ruang, $kep);
  
  if ($stmt->execute()) { 
    $success = "✅ Data berhasil ditambahkan."; 
  } else { 
    $error = "❌ Gagal menyimpan: " . $conn->error; 
  }
}
?>

<?php include '../../../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Tambah - Peminjaman Ruangan</h4>
  <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>

<?php if ($success): ?>
  <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>
<?php if ($error): ?>
  <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Nama Peminjam</label>
        <input type="text" class="form-control" name="nama_peminjam" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Tanggal Pemakaian</label>
        <input type="date" class="form-control" name="tanggal" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Jam Mulai</label>
        <input type="time" class="form-control" name="jam" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Jam Selesai</label>
        <input type="time" class="form-control" name="jam_selesai" required>
      </div>
      <div class="mb-3">
      <label class="form-label">Divisi</label>
        <select class="form-select" name="divisi" required>
        <option value="">-- Pilih --</option>
        <option>FA</option>
        <option>ITDS</option>
        <option>HRGA</option>
        <option>MKT/PRD</option>
        <option>SAS/SLS</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Ruangan</label>
        <select class="form-select" name="ruangan" required>
          <option value="">-- Pilih --</option>
          <option>Srikandi</option>
          <option>Gatotkaca</option>
          <option>Arjuna</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Keperluan</label>
        <input type="text" class="form-control" name="keperluan">
      </div>
      <div class="d-grid">
        <button class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<?php include '../../../layout/footer.php'; ?>
