<?php
// Run this once to create an admin user. After creation, delete this file for security.
require_once __DIR__.'/../../includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = $_POST['password'];
  if ($username && $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO admins (username, password) VALUES (?, ?)');
    try {
      $stmt->execute([$username, $hash]);
      echo 'Admin created. Please delete this file (public/admin/setup_admin.php) for security.';
      exit;
    } catch (Exception $e) {
      echo 'Error: ' . $e->getMessage();
    }
  } else {
    echo 'Provide username and password.';
  }
}
?>
<form method="post">
  <label>Username: <input name="username"></label><br>
  <label>Password: <input name="password" type="password"></label><br>
  <button type="submit">Create Admin</button>
</form>
