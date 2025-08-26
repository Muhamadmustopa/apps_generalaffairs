
<?php require_once '../../auth.php'; require_once '../../config/db.php'; require_once '../../helpers.php'; ?>
<?php
$id = intval($_GET['id'] ?? 0);
$data = $conn->query("SELECT * FROM perawatan_furniture WHERE id={$id}")->fetch_assoc();
if(!$data){ die("Data tidak ditemukan."); }
$success=$error="";
if($_SERVER['REQUEST_METHOD']==='POST'){
$nama_barang = trim($_POST['nama_barang'] ?? '');
$tanggal_perbaikan = trim($_POST['tanggal_perbaikan'] ?? '');
$biaya_service = trim($_POST['biaya_service'] ?? '');
$petugas = trim($_POST['petugas'] ?? '');
$keterangan = trim($_POST['keterangan'] ?? '');

  $stmt = $conn->prepare("UPDATE perawatan_furniture SET `nama_barang`=?, `tanggal_perbaikan`=?, `biaya_service`=?, `petugas`=?, `keterangan`=? WHERE id=?");
  $stmt->bind_param("ssdssi", $nama_barang, $tanggal_perbaikan, $biaya_service, $petugas, $keterangan, $id);
  if($stmt->execute()){
    $success="Perubahan disimpan.";
    $data=$conn->query("SELECT * FROM perawatan_furniture WHERE id={$id}")->fetch_assoc();
  } else { $error="Gagal menyimpan: ".$conn->error; }
}
?>
<?php include '../../layout/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Edit - Perawatan Furniture/Elektronik</h4>
  <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>
<?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<div class="card"><div class="card-body">
  <form method="post">

      <div class="mb-3"><label class="form-label">Nama Barang</label><input type="text" class="form-control" name="nama_barang" value="<?php echo e($data['nama_barang']); ?>" required></div>
      <div class="mb-3"><label class="form-label">Tanggal Perbaikan</label><input type="date" class="form-control" name="tanggal_perbaikan" value="<?php echo e($data['tanggal_perbaikan']); ?>" required></div>
      <div class="mb-3"><label class="form-label">Biaya Service/Part</label><input type="text" class="form-control" name="biaya_service" value="<?php echo e($data['biaya_service']); ?>" step="0.01" required></div>
      <div class="mb-3"><label class="form-label">Petugas</label><input type="text" class="form-control" name="petugas" value="<?php echo e($data['petugas']); ?>" required></div>
      <div class="mb-3"><label class="form-label">Keterangan</label><input type="text" class="form-control" name="keterangan" value="<?php echo e($data['keterangan']); ?>" required></div>
    <div class="d-grid"><button class="btn btn-primary">Simpan Perubahan</button></div>
  </form>
</div></div>
<?php include '../../layout/footer.php'; ?>
