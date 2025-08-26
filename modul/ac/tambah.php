
<?php require_once '../../auth.php'; require_once '../../config/db.php'; ?>
<?php
$success=$error="";
if($_SERVER['REQUEST_METHOD']==='POST'){
$nama_ac = trim($_POST['nama_ac'] ?? '');
$tanggal = trim($_POST['tanggal'] ?? '');
$status = trim($_POST['status'] ?? '');
$petugas = trim($_POST['petugas'] ?? '');
$keterangan = trim($_POST['keterangan'] ?? '');

  $stmt = $conn->prepare("INSERT INTO perawatan_ac (`nama_ac`, `tanggal`, `status`, `petugas`, `keterangan`, created_by) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("sssssi", $nama_ac, $tanggal, $status, $petugas, $keterangan, $_SESSION['user']['id']);
  if($stmt->execute()){ $success="Data berhasil ditambahkan."; } else { $error="Gagal menyimpan: ".$conn->error; }
}
?>
<?php include '../../layout/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Tambah - Perawatan AC</h4>
  <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>
<?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<div class="card"><div class="card-body">
  <form method="post">

      <div class="mb-3"><label class="form-label">Nama AC</label><input type="text" class="form-control" name="nama_ac" required></div>
      <div class="mb-3"><label class="form-label">Tanggal</label><input type="date" class="form-control" name="tanggal" required></div>
      <div class="mb-3"><label class="form-label">Lokasi</label><select class="form-select" name="lokasi" required><option value="">-- Pilih Lokasi --</option><option value="itds">ITDS</option><option value="hrga">HRGA</option><option value="fa">FA</option><option value="fa">FA</option><option value="sas">SAS</option><option value="sls">SLS</option><option value="mkt">MKT/PRD</option><option value="Director">R.Director</option><option value="srikandi">R.Srikandi</option><option value="gatotkaca">R.Gatotkaca</option><option value="arjuna">R.Arjuna</option><option value="recepsionst">Recepsionist</option><option value="ug">Gudang UG</option><option value="gdg">Gudang G MKT</option><option value="bizpark">Bizpark C01</option><option value="bizpark1">Bizpark B05</option><option value="bizpark2">Bizpark C26</option></select></div>
      <div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status" required><option value="">-- Pilih Status --</option><option value="Selesai">Selesai</option><option value="Belum">Belum</option><option value="On Process">On Process</option></select></div>
      <div class="mb-3"><label class="form-label">Petugas</label><input type="text" class="form-control" name="petugas" required></div>
      <div class="mb-3"><label class="form-label">Keterangan</label><input type="text" class="form-control" name="keterangan" required></div>
    <div class="d-grid"><button class="btn btn-primary">Simpan</button></div>
  </form>
</div></div>
<?php include '../../layout/footer.php'; ?>
