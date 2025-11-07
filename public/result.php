<?php
require_once __DIR__.'/../includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$user_id = $_SESSION['user_id'];
$subject_id = isset($_GET['subject']) ? (int)$_GET['subject'] : 0;

$attempt = null;
if ($subject_id) {
  $stmt = $pdo->prepare('SELECT a.*, s.name as subject_name FROM attempts a JOIN subjects s ON s.id = a.subject_id WHERE a.user_id = ? AND a.subject_id = ?');
  $stmt->execute([$user_id, $subject_id]);
  $attempt = $stmt->fetch();
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Result</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <h1>Result</h1>
    <?php if (!$attempt): ?>
      <p>No attempt found for this subject.</p>
    <?php else: ?>
      <p>Subject: <?= e($attempt['subject_name']) ?></p>
      <p>Score: <?= e($attempt['score']) ?></p>
      <p>Taken At: <?= e($attempt['taken_at']) ?></p>
    <?php endif; ?>
    <p><a href="select_subject.php">Back to Subjects</a></p>
  </div>
</body>
</html>
