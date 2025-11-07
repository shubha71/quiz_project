<?php
require_once __DIR__.'/../../includes/db.php';
if (!isset($_SESSION['admin_id'])) { header('Location: admin_login.php'); exit; }

// fetch questions with subject name
$stmt = $pdo->query('SELECT q.*, s.name as subject_name FROM questions q JOIN subjects s ON s.id = q.subject_id ORDER BY q.id DESC');
$questions = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset='utf-8'><title>Admin Dashboard</title></head><body>
<div class="container">
  <h1>Admin Dashboard</h1>
  <p><a href="add_question.php">Add Question</a> | <a href="../logout.php">Logout</a></p>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Subject</th><th>Question</th><th>Answer</th><th>Actions</th></tr>
    <?php foreach($questions as $q): ?>
      <tr>
        <td><?= e($q['id']) ?></td>
        <td><?= e($q['subject_name']) ?></td>
        <td><?= e($q['question']) ?></td>
        <td><?= e($q['answer']) ?></td>
        <td>
          <a href="edit_question.php?id=<?= $q['id'] ?>">Edit</a> |
          <a href="delete_question.php?id=<?= $q['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
</body></html>
