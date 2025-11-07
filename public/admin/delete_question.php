<?php
require_once __DIR__.'/../../includes/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: admin_login.php'); exit; }
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
  $stmt = $pdo->prepare('DELETE FROM questions WHERE id = ?');
  $stmt->execute([$id]);
}
header('Location: dashboard.php'); exit;
?>