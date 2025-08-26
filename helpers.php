
<?php
function e($s){ return htmlspecialchars($s ?? "", ENT_QUOTES, 'UTF-8'); }
function is_admin(){ return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'; }
function active($needle){
  $uri = $_SERVER['REQUEST_URI'] ?? '';
  return (strpos($uri, $needle) !== false) ? 'active' : '';
}
?>
