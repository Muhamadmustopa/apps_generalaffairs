<?php require_once '../../auth.php'; require_once '../../config/db.php'; ?>
<?php $id=intval($_GET['id']??0); $conn->query("DELETE FROM perawatan_furniture WHERE id={$id}"); header("Location: index.php"); exit; ?>
