<?php
require_once 'config/db.php';
session_start();

$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username'] ?? '');
    $fullname  = trim($_POST['full_name'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    // cek password sama
    if ($password !== $confirm) {
        $error = "Password tidak sama!";
    } else {
        // cek username sudah ada atau belum
        $check = $conn->prepare("SELECT id FROM users WHERE username=?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Username sudah terdaftar!";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $conn->prepare("INSERT INTO users(username, full_name, password, role) VALUES (?,?,?,?)");
            $role = "user"; // default role user biasa
            $stmt->bind_param("ssss", $username, $fullname, $hash, $role);
            if ($stmt->execute()) {
                // ambil id user yang baru ditambahkan
                $new_id = $stmt->insert_id;

                // simpan ke session supaya langsung login
                $_SESSION['user'] = [
                    'id' => $new_id,
                    'username' => $username,
                    'full_name' => $fullname,
                    'role' => $role
                ];

                // redirect langsung ke dashboard
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Gagal daftar: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Akun</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f8f9fa; }
    .register-box {
      max-width: 450px;
      margin: 50px auto;
      padding: 30px;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .register-box img {
      width: 90px;
      display: block;
      margin: 0 auto 15px;
    }
  </style>
</head>
<body>
  <div class="register-box">
      <img src="assets/img/map-log.png" alt="Logo" class="mb-4" width="120">
    <h3 class="text-center mb-3">Daftar Akun</h3>

    <?php if($error): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" action="register.php">
      <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="full_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="confirm_password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-success w-100">Daftar</button>
    </form>

    <hr>
    <p class="text-center">Sudah punya akun? <a href="login.php">Login di sini</a></p>
  </div>
</body>
</html>
