<?php 
require_once '../../auth.php'; 
require_once '../../config/db.php'; 

$id = intval($_GET['id'] ?? 0);

// hapus data
$conn->query("DELETE FROM ruangan WHERE id={$id}");

// kembali ke index
header("Location: index.php");
exit;
?>
