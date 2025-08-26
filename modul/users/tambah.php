
<?php require_once '../../auth.php'; require_once '../../config/db.php'; ?>
<?php if($_SESSION['user']['role']!=='admin'){ die('Hanya admin.'); } ?>
<?php
$success=$error="";
if($_SERVER['REQUEST_METHOD']==='POST'){
  $username=trim($_POST['username']??'');
  $full=trim($_POST['full_name']??'');
  $role=$_POST['role']??'user';
  $pass=password_hash($_POST['password']??'', PASSWORD_BCRYPT);
  $stmt=$conn->prepare("INSERT INTO users(username, full_name, password, role) VALUES (?,?,?,?)");
  $stmt->bind_param("ssss",$username,$full,$pass,$role);
  if($stmt->execute()){ $success="User ditambahkan."; } else { $error="Gagal: ".$conn->error; }
}
?>
<?php include '../../layout/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Tambah User</h4>
  <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>
<?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
<?php if($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<div class="card"><div class="card-body">
<form method="post">
  <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required></div>
  <div class="mb-3"><label class="form-label">Nama Lengkap</label><input class="form-control" name="full_name" required></div>
  <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
  <div class="mb-3">
    <label class="form-label">Role</label>
    <select class="form-select" name="role">
      <option value="user">user</option>
      <option value="admin">admin</option>
    </select>
  </div>
  <div class="d-grid"><button class="btn btn-primary">Simpan</button></div>
</form>
</div></div>
<?php include '../../layout/footer.php'; ?>
