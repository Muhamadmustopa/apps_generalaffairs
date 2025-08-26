
<?php require_once '../../auth.php'; require_once '../../config/db.php'; ?>
<?php
$success=$error="";
if($_SERVER['REQUEST_METHOD']==='POST'){
$nama_kendaraan = trim($_POST['nama_kendaraan'] ?? '');
$no_polisi = trim($_POST['no_polisi'] ?? '');
$tanggal_service = trim($_POST['tanggal_service'] ?? '');
$biaya_service = trim($_POST['biaya_service'] ?? '');
$kilometer = trim($_POST['kilometer'] ?? '');
$petugas = trim($_POST['petugas'] ?? '');
$keterangan = trim($_POST['keterangan'] ?? '');

  $stmt = $conn->prepare("INSERT INTO perawatan_kendaraan (`nama_kendaraan`, `no_polisi`, `tanggal_service`, `biaya_service`, `kilometer`, `petugas`, `keterangan`, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sssdissi", $nama_kendaraan, $no_polisi, $tanggal_service, $biaya_service, $kilometer, $petugas, $keterangan, $_SESSION['user']['id']);
  if($stmt->execute()){ $success="Data berhasil ditambahkan."; } else { $error="Gagal menyimpan: ".$conn->error; }
}
?>
<?php include '../../layout/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Tambah - Perawatan Kendaraan</h4>
  <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>
<?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<div class="card"><div class="card-body">
  <form method="post">

      <div class="mb-3"><label class="form-label">Nama Kendaraan</label><input type="text" class="form-control" name="nama_kendaraan" required></div>
      <div class="mb-3"><label class="form-label">No. Polisi</label><input type="text" class="form-control" name="no_polisi" required></div>
      <div class="mb-3"><label class="form-label">Tanggal Service</label><input type="date" class="form-control" name="tanggal_service" required></div>
      <div class="mb-3"><label class="form-label">Biaya Service</label><input type="text" class="form-control" name="biaya_service" id="biaya_service" required></div>
      <div class="mb-3"><label class="form-label">Kilometer</label><input type="number" class="form-control" name="kilometer" required></div>
      <div class="mb-3"><label class="form-label">Petugas</label><input type="text" class="form-control" name="petugas" required></div>
      <div class="mb-3"><label class="form-label">Keterangan</label><input type="text" class="form-control" name="keterangan" required></div>
    <div class="d-grid"><button class="btn btn-primary">Simpan</button></div>
  </form>
</div></div>
<?php include '../../layout/footer.php'; ?>
