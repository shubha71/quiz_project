<?php
require_once __DIR__.'/../includes/db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$user_id = $_SESSION['user_id'];
$subject_id = isset($_GET['subject']) ? (int)$_GET['subject'] : 0;
if (!$subject_id) { header('Location: select_subject.php'); exit; }

// prevent multiple attempts
$check = $pdo->prepare('SELECT * FROM attempts WHERE user_id = ? AND subject_id = ?');
$check->execute([$user_id, $subject_id]);
if ($check->fetch()) {
  header('Location: result.php?subject=' . $subject_id); exit;
}

$q = $pdo->prepare('SELECT id FROM questions WHERE subject_id = ? ORDER BY id');
$q->execute([$subject_id]);
$all = $q->fetchAll(PDO::FETCH_COLUMN);
if (empty($all)) { die('No questions for this subject.'); }

if (!isset($_SESSION['quiz']) || $_SESSION['quiz']['subject'] !== $subject_id) {
  $_SESSION['quiz'] = [
    'subject' => $subject_id,
    'order' => $all,
    'pos' => 0,
    'answers' => []
  ];
}

$quiz =& $_SESSION['quiz'];
$pos = $quiz['pos'];
$qid = $quiz['order'][$pos];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $selected = $_POST['answer'] ?? null;
  $quiz['answers'][$qid] = $selected;

  if (isset($_POST['next'])) {
    if ($pos < count($quiz['order']) - 1) $quiz['pos']++;
    header('Location: quiz.php?subject=' . $subject_id); exit;
  }
  if (isset($_POST['prev'])) {
    if ($pos > 0) $quiz['pos']--;
    header('Location: quiz.php?subject=' . $subject_id); exit;
  }
  if (isset($_POST['submit'])) {
    $score = 0;
    $placeholders = implode(',', array_fill(0, count($quiz['order']), '?'));
    $stmt = $pdo->prepare("SELECT id, answer FROM questions WHERE id IN ($placeholders)");
    $stmt->execute($quiz['order']);
    $rows = $stmt->fetchAll();
    foreach ($rows as $r) {
      $id = $r['id'];
      if (isset($quiz['answers'][$id]) && $quiz['answers'][$id] == $r['answer']) $score++;
    }
    $ins = $pdo->prepare('INSERT INTO attempts (user_id, subject_id, score) VALUES (?, ?, ?)');
    $ins->execute([$user_id, $subject_id, $score]);
    unset($_SESSION['quiz']);
    header('Location: result.php?subject=' . $subject_id); exit;
  }
}

$stmt = $pdo->prepare('SELECT * FROM questions WHERE id = ?');
$stmt->execute([$qid]);
$question = $stmt->fetch();
$selected = $quiz['answers'][$qid] ?? null;
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Quiz - Question <?= $pos + 1 ?></title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <h2>Question <?= $pos + 1 ?> / <?= count($quiz['order']) ?></h2>
    <form method="post">
      <div class="question-box">
        <p><?= e($question['question']) ?></p>
        <?php for ($i=1;$i<=4;$i++):
          $op = $question['op'.$i];
          if (!$op) continue;
        ?>
          <label><input type="radio" name="answer" value="<?= e($op) ?>" <?= $selected === $op ? 'checked' : '' ?>> <?= e($op) ?></label>
        <?php endfor; ?>
      </div>
      <div class="controls">
        <?php if ($pos > 0): ?><button name="prev">Previous</button><?php endif; ?>
        <?php if ($pos < count($quiz['order']) - 1): ?><button name="next">Next</button><?php endif; ?>
        <?php if ($pos == count($quiz['order']) - 1): ?><button name="submit" onclick="return confirm('Submit quiz?')">Submit</button><?php endif; ?>
      </div>
    </form>
    <p><a href="select_subject.php">Cancel & back</a></p>
  </div>
</body>
</html>
