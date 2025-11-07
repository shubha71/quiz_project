<?php
require_once __DIR__.'/../../includes/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: admin_login.php'); exit; }
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM questions WHERE id = ?'); $stmt->execute([$id]); $q = $stmt->fetch();
if (!$q) { echo 'Not found'; exit; }
$subs = $pdo->query('SELECT id,name FROM subjects ORDER BY name')->fetchAll();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $subject_id = (int)$_POST['subject_id'];
  $question = trim($_POST['question']);
  $op1 = trim($_POST['op1']); $op2 = trim($_POST['op2']); $op3 = trim($_POST['op3']); $op4 = trim($_POST['op4']); $answer = trim($_POST['answer']);
  if (!$subject_id || !$question || !$op1 || !$op2 || !$answer) $errors[] = 'Fill required fields.';
  if (empty($errors)) {
    $stmt = $pdo->prepare('UPDATE questions SET subject_id=?, question=?, op1=?, op2=?, op3=?, op4=?, answer=? WHERE id=?');
    $stmt->execute([$subject_id, $question, $op1, $op2, $op3, $op4, $answer, $id]);
    header('Location: dashboard.php'); exit;
  }
}
?>
<!doctype html><html><head><meta charset='utf-8'><title>Edit Question</title></head><body>
<div class="container">
  <h1>Edit Question</h1>
  <?php if ($errors) echo '<div class="errors">'.e(implode('<br>',$errors)).'</div>'; ?>
  <form method="post">
    <label>Subject</label>
    <select name="subject_id">
      <?php foreach($subs as $s): ?>
        <option value="<?= $s['id'] ?>" <?= $q['subject_id']==$s['id']? 'selected':'' ?>><?= e($s['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <label>Question</label><textarea name="question" rows="3"><?= e($q['question']) ?></textarea>
    <label>Option 1</label><input name="op1" value="<?= e($q['op1']) ?>">
    <label>Option 2</label><input name="op2" value="<?= e($q['op2']) ?>">
    <label>Option 3</label><input name="op3" value="<?= e($q['op3']) ?>">
    <label>Option 4</label><input name="op4" value="<?= e($q['op4']) ?>">
    <label>Answer (exact text of correct option)</label><input name="answer" value="<?= e($q['answer']) ?>">
    <button type="submit">Update</button>
  </form>
  <p><a href="dashboard.php">Back</a></p>
</div>
</body></html>
