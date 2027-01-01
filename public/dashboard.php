<?php
// public/dashboard.php
session_start();
if (empty($_SESSION['authenticated'])) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Dashboard</title><link rel="stylesheet" href="styles.css"></head>
<body>
  <div class="container">
    <div class="login-box">
      <h1>Welcome — you are authenticated</h1>
      <p><a href="logout.php">Logout</a></p>
    </div>
  </div>
</body></html>
