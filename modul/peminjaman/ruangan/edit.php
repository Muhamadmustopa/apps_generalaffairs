<?php 
require_once '../../../auth.php'; 
require_once '../../../config/db.php'; 
require_once '../../../helpers.php'; 

$id = intval($_GET['id'] ?? 0);
if($id <= 0){
    header("Location: index.php");
    exit;
}

// Ambil data lama
$stmt = $conn->prepare("SELECT * FROM ruangan WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if(!$data){
    header("Location: index.php");
    exit;
}

$success = $error = "";
if($_SERVER['REQUEST_METHOD']==='POST'){
  $nama   = trim($_POST['nama_peminjam'] ?? '');
  $tgl    = trim($_POST['tanggal'] ?? '');
  $jam    = trim($_POST['jam'] ?? '');
  $jam_s  = trim($_POST['jam_selesai'] ?? '');
  $divisi = trim($_POST['divisi'] ?? '');
  $ruang  = trim($_POST['ruangan'] ?? '');
  $kep    = trim($_POST['keperluan'] ?? '');

  $stmt = $conn->prepare("UPDATE ruangan 
        SET nama_peminjam=?, tanggal=?, jam=?, jam_selesai=?, divisi=?, ruangan=?, keperluan=? 
        WHERE id=?");
  $stmt->bind_param("sssssssi", $nama, $tgl, $jam, $jam_s, $divisi, $ruang, $kep, $id);
  
  if($stmt->execute()){ 
    $success="Data berhasil diperbarui."; 
    // reload data terbaru
    $data = [
      'nama_peminjam'=>$nama,
      'tanggal'=>$tgl,
      'jam'=>$jam,
      'jam_selesai'=>$jam_s,
      'divisi'=>$divisi,
      'ruangan'=>$ruang,
      'keperluan'=>$kep
    ];
  } else { 
    $error="Gagal menyimpan: ".$conn->error; 
  }
}
?>
<?php include '../../../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Edit - Peminjaman Ruangan</h4>
  <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>

<?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<div class="card"><div class="card-body">
  <form method="post">
    <div class="mb-3"><label class="form-label">Nama Peminjam</label>
      <input type="text" class="form-control" name="nama_peminjam" 
             value="<?= e($data['nama_peminjam']); ?>" required>
    </div>
    <div class="mb-3"><label class="form-label">Tanggal Pemakaian</label>
      <input type="date" class="form-control" name="tanggal" 
             value="<?= e($data['tanggal']); ?>" required>
    </div>
    <div class="mb-3"><label class="form-label">Jam Pemakaian</label>
      <input type="time" class="form-control" name="jam" 
             value="<?= e($data['jam']); ?>" required>
    </div>
    <div class="mb-3"><label class="form-label">Jam Selesai</label>
      <input type="time" class="form-control" name="jam_selesai" 
             value="<?= e($data['jam_selesai']); ?>" required>
    </div>
    <div class="mb-3"><label class="form-label">Divisi</label>
      <select class="form-select" name="divisi" required>
        <option value="">-- Pilih --</option>
        <div class="mb-3"><label class="form-label">Divisi</label>
  <select class="form-select" name="divisi" required>
    <option value="">-- Pilih --</option>
    <option <?= $data['divisi']=="FA"?"selected":""; ?>>FA</option>
    <option <?= $data['divisi']=="ITDS"?"selected":""; ?>>ITDS</option>
    <option <?= $data['divisi']=="HRGA"?"selected":""; ?>>HRGA</option>
    <option <?= $data['divisi']=="MKT/PRD"?"selected":""; ?>>MKT/PRD</option>
    <option <?= $data['divisi']=="SAS/SLS"?"selected":""; ?>>SAS/SLS</option>
  </select>
</div>

      </select>
    </div>
    <div class="mb-3"><label class="form-label">Ruangan</label>
      <select class="form-select" name="ruangan" required>
        <option value="">-- Pilih --</option>
        <option <?= $data['ruangan']=="Srikandi"?"selected":""; ?>>Srikandi</option>
        <option <?= $data['ruangan']=="Gatotkaca"?"selected":""; ?>>Gatotkaca</option>
        <option <?= $data['ruangan']=="Arjuna"?"selected":""; ?>>Arjuna</option>
      </select>
    </div>
    <div class="mb-3"><label class="form-label">Keperluan</label>
      <input type="text" class="form-control" name="keperluan" 
             value="<?= e($data['keperluan']); ?>">
    </div>
    <div class="d-grid"><button class="btn btn-primary">Update</button></div>
  </form>
</div></div>

<?php include '../../../layout/footer.php'; ?>
