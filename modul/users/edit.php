
<?php require_once '../../auth.php'; require_once '../../config/db.php'; require_once '../../helpers.php'; ?>
<?php if(!is_admin()){ die('Hanya admin.'); } ?>
<?php
$id = intval($_GET['id']??0);
$data = $conn->query("SELECT * FROM users WHERE id={$id}")->fetch_assoc();
if(!$data){ die('User tidak ditemukan'); }
$success=$error="";
if($_SERVER['REQUEST_METHOD']==='POST'){
  $username=trim($_POST['username']??'');
  $full=trim($_POST['full_name']??'');
  $role=$_POST['role']??'user';
  $pass=$_POST['password']??'';
  if($pass!==""){
    $hash=password_hash($pass, PASSWORD_BCRYPT);
    $stmt=$conn->prepare("UPDATE users SET username=?, full_name=?, role=?, password=? WHERE id=?");
    $stmt->bind_param("ssssi",$username,$full,$role,$hash,$id);
  } else {
    $stmt=$conn->prepare("UPDATE users SET username=?, full_name=?, role=? WHERE id=?");
    $stmt->bind_param("sssi",$username,$full,$role,$id);
  }
  if($stmt->execute()){ $success="Perubahan disimpan."; $data=$conn->query("SELECT * FROM users WHERE id={$id}")->fetch_assoc(); } else { $error="Gagal: ".$conn->error; }
}
?>
<?php include '../../layout/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Edit User</h4>
  <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>
<?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<div class="card"><div class="card-body">
<form method="post">
  <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" value="<?php echo e($data['username']); ?>" required></div>
  <div class="mb-3"><label class="form-label">Nama Lengkap</label><input class="form-control" name="full_name" value="<?php echo e($data['full_name']); ?>" required></div>
  <div class="mb-3"><label class="form-label">Password (kosongkan bila tidak diubah)</label><input type="password" class="form-control" name="password"></div>
  <div class="mb-3">
    <label class="form-label">Role</label>
    <select class="form-select" name="role">
      <option <?php echo $data['role']=='user'?'selected':''; ?> value="user">user</option>
      <option <?php echo $data['role']=='admin'?'selected':''; ?> value="admin">admin</option>
    </select>
  </div>
  <div class="d-grid"><button class="btn btn-primary">Simpan</button></div>
</form>
</div></div>
<?php include '../../layout/footer.php'; ?>
