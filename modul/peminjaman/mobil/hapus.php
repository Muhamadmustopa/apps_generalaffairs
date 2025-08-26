<?php 
require_once '../../../auth.php'; 
require_once '../../../config/db.php'; 
require_once '../../../helpers.php';

$id = intval($_GET['id'] ?? 0);

if($id > 0){
    $stmt = $conn->prepare("DELETE FROM mobil WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// kembali ke index
header("Location: index.php");
exit;
?>
