
<?php
require_once __DIR__.'/../../includes/db.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD']==='POST'){
  $user = $_POST['username']; $pass = $_POST['password'];
  $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
  $stmt->execute([$user]); $a = $stmt->fetch();
  if ($a && password_verify($pass, $a['password'])){
    $_SESSION['admin_id'] = $a['id']; header('Location: dashboard.php'); exit;
  } else $errors[] = 'Invalid credentials.';
}
?>
<!doctype html><html><head><meta charset='utf-8'><title>Admin Login</title></head><body>
<div class="container">
  <h1>Admin Login</h1>
  <?php if ($errors) echo '<div class="errors">'.e(implode('<br>',$errors)).'</div>'; ?>
  <form method="post">
    <label>Username</label><input name="username" required>
    <label>Password</label><input name="password" type="password" required>
    <button>Login</button>
  </form>
</div>
</body></html>
