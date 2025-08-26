<?php
session_start();
require_once __DIR__ . '/config/db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $conn->prepare("SELECT id, username, full_name, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user'] = [
                    'id'        => $row['id'],
                    'username'  => $row['username'],
                    'full_name' => $row['full_name'],
                    'role'      => $row['role']
                ];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "⚠️ Password salah!";
            }
        } else {
            $error = "⚠️ Username tidak ditemukan!";
        }
    } else {
        $error = "⚠️ Mohon isi username dan password.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - GA App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height:100vh;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-md-5">
        <div class="card shadow border-0 rounded-4">
          <div class="card-body p-4 p-md-5 text-center">
            <img src="assets/img/map-log.png" alt="Logo" class="mb-4" width="220">
            <h3 class="mb-1 fw-bold">Login</h3>
            <p class="text-muted">Manajemen Controlling General Affair</p>

            <?php if ($error): ?>
              <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
              <div class="mb-3 text-start">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
              </div>
              <div class="mb-3 text-start">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-primary w-100">Login</button>
               <hr>
    <p class="text-center">Belum punya akun? 
      <a href="register.php" class="btn btn-outline-success btn-sm">Daftar</a>
    </p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
