<?php 
require_once '../../auth.php'; 
require_once '../../config/db.php'; 
require_once '../../helpers.php'; 

$id = intval($_GET['id'] ?? 0);
$data = $conn->query("SELECT * FROM perawatan_ac WHERE id={$id}")->fetch_assoc();
if(!$data){ die("Data tidak ditemukan."); }

$success = $error = "";

if($_SERVER['REQUEST_METHOD']==='POST'){
    $nama_ac   = trim($_POST['nama_ac'] ?? '');
    $tanggal   = trim($_POST['tanggal'] ?? '');
    $divisi    = trim($_POST['divisi'] ?? '');
    $status    = trim($_POST['status'] ?? '');
    $petugas   = trim($_POST['petugas'] ?? '');
    $keterangan= trim($_POST['keterangan'] ?? '');

    $stmt = $conn->prepare("UPDATE perawatan_ac 
                            SET `nama_ac`=?, `tanggal`=?, `divisi`=?, `status`=?, `petugas`=?, `keterangan`=? 
                            WHERE id=?");
    $stmt->bind_param("ssssssi", $nama_ac, $tanggal, $divisi, $status, $petugas, $keterangan, $id);

    if($stmt->execute()){
        $success = "Perubahan disimpan.";
        // Refresh data setelah update
        $data = $conn->query("SELECT * FROM perawatan_ac WHERE id={$id}")->fetch_assoc();
    } else {
        $error = "Terjadi kesalahan: " . $stmt->error;
    }
}
?>
<?php include '../../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Edit - Perawatan AC</h4>
  <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>

<?php if($success): ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>
<?php if($error): ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Nama AC</label>
        <input type="text" class="form-control" name="nama_ac" value="<?php echo e($data['nama_ac']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Tanggal</label>
        <input type="date" class="form-control" name="tanggal" value="<?php echo e($data['tanggal']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Divisi</label>
        <select class="form-select" name="divisi" required>
          <option value="">-- Pilih Divisi --</option>
          <?php 
          $divisi_list = ['itds'=>'ITDS','hrga'=>'HRGA','fa'=>'FA','sas'=>'SAS','sls'=>'SLS','mkt'=>'MKT/PRD','Director'=>'R.Director','srikandi'=>'R.Srikandi','gatotkaca'=>'R.Gatotkaca','arjuna'=>'R.Arjuna','recepsionst'=>'Recepsionist','ug'=>'Gudang UG','gdg'=>'Gudang G MKT','bizpark'=>'Bizpark C01','bizpark1'=>'Bizpark B05','bizpark2'=>'Bizpark C26'];
          foreach($divisi_list as $key => $val){
              $sel = ($data['divisi']==$key) ? 'selected' : '';
              echo "<option value='$key' $sel>$val</option>";
          }
          ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Status</label>
        <select class="form-select" name="status" required>
          <option value="">-- Pilih Status --</option>
          <?php 
          $status_list = ['Selesai','Belum','On Process'];
          foreach($status_list as $s){
              $sel = ($data['status']==$s) ? 'selected' : '';
              echo "<option value='$s' $sel>$s</option>";
          }
          ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Petugas</label>
        <input type="text" class="form-control" name="petugas" value="<?php echo e($data['petugas']); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <input type="text" class="form-control" name="keterangan" value="<?php echo e($data['keterangan']); ?>" required>
      </div>
      <div class="d-grid">
        <button class="btn btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<?php include '../../layout/footer.php'; ?>
