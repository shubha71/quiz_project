<?php
// config.php - DB credentials and common settings
session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'quiz_app');
define('DB_USER', 'root');
define('DB_PASS', ''); // Set your DB password

function e($str) {
  return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>