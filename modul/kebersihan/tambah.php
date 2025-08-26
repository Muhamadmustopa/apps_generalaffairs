
<?php require_once '../../auth.php'; require_once '../../config/db.php'; ?>
<?php
$success=$error="";
if($_SERVER['REQUEST_METHOD']==='POST'){
$lokasi = trim($_POST['lokasi'] ?? '');
$tanggal = trim($_POST['tanggal'] ?? '');
$petugas = trim($_POST['petugas'] ?? '');
$keterangan = trim($_POST['keterangan'] ?? '');

  $stmt = $conn->prepare("INSERT INTO kebersihan_area (`lokasi`, `tanggal`, `petugas`, `keterangan`, created_by) VALUES (?, ?, ?, ?, ?)");
  $stmt->bind_param("ssssi", $lokasi, $tanggal, $petugas, $keterangan, $_SESSION['user']['id']);
  if($stmt->execute()){ $success="Data berhasil ditambahkan."; } else { $error="Gagal menyimpan: ".$conn->error; }
}
?>
<?php include '../../layout/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Tambah - Kebersihan Area</h4>
  <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>
<?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<div class="card"><div class="card-body">
  <form method="post">

      <div class="mb-3"><label class="form-label">Lokasi</label><input type="text" class="form-control" name="lokasi" required></div>
      <div class="mb-3"><label class="form-label">Tanggal</label><input type="date" class="form-control" name="tanggal" required></div>
      <div class="mb-3"><label class="form-label">Petugas</label><input type="text" class="form-control" name="petugas" required></div>
      <div class="mb-3"><label class="form-label">Keterangan</label><input type="text" class="form-control" name="keterangan" required></div>
    <div class="d-grid"><button class="btn btn-primary">Simpan</button></div>
  </form>
</div></div>
<?php include '../../layout/footer.php'; ?>
