<?php 
require_once '../../../auth.php'; 
require_once '../../../config/db.php'; 
require_once '../../../helpers.php'; 

$id = intval($_GET['id'] ?? 0);

// ambil data awal
$data = $conn->query("SELECT * FROM mobil WHERE id={$id}")->fetch_assoc();
if(!$data){ die("Data tidak ditemukan."); }

$success = $error = "";
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $tanggal = trim($_POST['tanggal_pinjam'] ?? '');
  $nama    = trim($_POST['nama_pemohon'] ?? '');
  $nopol   = trim($_POST['no_polisi'] ?? '');
  $divisi  = trim($_POST['divisi'] ?? '');
  $driver  = trim($_POST['driver'] ?? '');
  $ket     = trim($_POST['keterangan'] ?? '');

  $stmt = $conn->prepare("UPDATE mobil 
                          SET tanggal_pinjam=?, nama_pemohon=?, no_polisi=?, divisi=?, driver=?, keterangan=? 
                          WHERE id=?");
  $stmt->bind_param("ssssssi", $tanggal, $nama, $nopol, $divisi, $driver, $ket, $id);
  
  if($stmt->execute()){
    $success = "Perubahan disimpan.";
    $data = $conn->query("SELECT * FROM mobil WHERE id={$id}")->fetch_assoc(); // refresh data
  } else {
    $error = "Gagal menyimpan: ".$conn->error;
  }
}
?>

<?php include '../../../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Edit - Peminjaman Kendaraan</h4>
  <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>

<?php if($success): ?><div class="alert alert-success"><?= $success; ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?= $error; ?></div><?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Tanggal Pinjam</label>
        <input type="date" class="form-control" name="tanggal_pinjam" value="<?= e($data['tanggal_pinjam']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Nama Pemohon</label>
        <input type="text" class="form-control" name="nama_pemohon" value="<?= e($data['nama_pemohon']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">No Polisi</label>
        <select class="form-select" name="no_polisi" required>
          <?php 
            $opsi = ["B 2472 SMD","B 2454 TIB","B 1090 RZB"];
            foreach($opsi as $o){
              $sel = ($data['no_polisi'] == $o) ? "selected" : "";
              echo "<option value='$o' $sel>$o</option>";
            }
          ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Divisi</label>
        <input type="text" class="form-control" name="divisi" value="<?= e($data['divisi']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Driver</label>
        <select class="form-select" name="driver" required>
          <?php 
            $drivers = ["Apso","Yani","GA"];
            foreach($drivers as $d){
              $sel = ($data['driver'] == $d) ? "selected" : "";
              echo "<option value='$d' $sel>$d</option>";
            }
          ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <input type="text" class="form-control" name="keterangan" value="<?= e($data['keterangan']); ?>">
      </div>
      <div class="d-grid">
        <button class="btn btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<?php include '../../../layout/footer.php'; ?>
