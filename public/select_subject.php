<?php
require_once __DIR__.'/../includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$stmt = $pdo->query('SELECT id, name FROM subjects ORDER BY name');
$subjects = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $subject_id = (int)$_POST['subject_id'];
  header('Location: quiz.php?subject=' . $subject_id); exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Select Subject - Quiz</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <h1>Hello, <?= e($_SESSION['name']) ?></h1>
    <h2>Select subject</h2>
    <form method="post">
      <?php foreach ($subjects as $s): ?>
        <div class="subject-row">
          <input type="radio" name="subject_id" value="<?= $s['id'] ?>" required> <?= e($s['name']) ?>
        </div>
      <?php endforeach; ?>
      <button type="submit">Start Quiz</button>
    </form>
    <p><a href="logout.php">Logout</a></p>
  </div>
</body>
</html>
