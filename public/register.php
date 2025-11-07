<?php
require_once __DIR__.'/../includes/db.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $confirm = $_POST['confirm'];

  if (!$name || !$email || !$password) $errors[] = 'Please fill all required fields.';
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';
  if ($password !== $confirm) $errors[] = 'Passwords do not match.';

  if (empty($errors)) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
    try {
      $stmt->execute([$name, $email, $hash]);
      header('Location: login.php?registered=1'); exit;
    } catch (PDOException $ex) {
      if ($ex->getCode() == 23000) $errors[] = 'Email already registered.';
      else $errors[] = $ex->getMessage();
    }
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register - Quiz</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="container">
    <h1>Create account</h1>
    <?php if (!empty($errors)): ?>
      <div class="errors"><?= e(implode('<br>', $errors)) ?></div>
    <?php endif; ?>
    <form method="post">
      <label>Name</label>
      <input name="name" required>
      <label>Email</label>
      <input name="email" type="email" required>
      <label>Password</label>
      <input name="password" type="password" required>
      <label>Confirm Password</label>
      <input name="confirm" type="password" required>
      <button type="submit">Register</button>
    </form>
    <p>Already have account? <a href="login.php">Login</a></p>
  </div>
</body>
</html>
