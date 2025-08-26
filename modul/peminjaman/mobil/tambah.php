<?php 
require_once '../../../auth.php'; 
require_once '../../../config/db.php'; 
require_once '../../../helpers.php'; 

$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = trim($_POST['tanggal_pinjam'] ?? '');
    $nama    = trim($_POST['nama_pemohon'] ?? '');
    $nopol   = trim($_POST['no_polisi'] ?? '');
    $divisi  = trim($_POST['divisi'] ?? '');
    $driver  = trim($_POST['driver'] ?? '');
    $ket     = trim($_POST['keterangan'] ?? '');

    $stmt = $conn->prepare("INSERT INTO mobil 
        (`tanggal_pinjam`, `nama_pemohon`, `no_polisi`, `divisi`, `driver`, `keterangan`) 
        VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $tanggal, $nama, $nopol, $divisi, $driver, $ket);

  

    if ($stmt->execute()) {
        $success = "Data berhasil ditambahkan.";
    } else {
        $error = "Gagal menyimpan: " . $conn->error;
    }
}
?>

<?php include '../../../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Tambah - Peminjaman Kendaraan</h4>
  <a class="btn btn-secondary" href="index.php">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<?php if ($success): ?>
  <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($error): ?>
  <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Tanggal Pinjam</label>
        <input type="date" class="form-control" name="tanggal_pinjam" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Nama Pemohon</label>
        <input type="text" class="form-control" name="nama_pemohon" required>
      </div>

      <div class="mb-3">
        <label class="form-label">No Polisi</label>
        <select class="form-select" name="no_polisi" required>
          <option value="">-- Pilih --</option>
          <option value="B 2472 SMD">B 2472 SMD</option>
          <option value="B 2454 TIB">B 2454 TIB</option>
          <option value="B 1090 RZB">B 1090 RZB</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Divisi</label>
        <input type="text" class="form-control" name="divisi" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Driver</label>
        <select class="form-select" name="driver" required>
          <option value="">-- Pilih --</option>
          <option value="Apso">Apso</option>
          <option value="Yani">Yani</option>
          <option value="GA">GA</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <input type="text" class="form-control" name="keterangan">
      </div>

      <div class="d-grid">
        <button class="btn btn-primary" type="submit">
          <i class=></i> Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<?php include '../../../layout/footer.php'; ?>
