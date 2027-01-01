<?php
// public/verify.php
session_start();
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/db.php';
use Sonata\GoogleAuthenticator\GoogleAuthenticator;

if (empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }
$uid = $_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT twofa_secret FROM users WHERE id = ?');
$stmt->execute([$uid]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code'] ?? '');
    $ga = new GoogleAuthenticator();
    if ($ga->checkCode($user['twofa_secret'], $code)) {
        session_regenerate_id(true);
        $_SESSION['authenticated'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid code';
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Verify</title><link rel="stylesheet" href="styles.css"></head>
<body>
  <div class="container">
    <div class="login-box">
      <h1>Enter 2FA code</h1>
      <?php if ($error): ?><p class="error"><?=htmlspecialchars($error)?></p><?php endif; ?>
      <form method="post">
        <div class="input-group">
          <label for="code">Code</label>
          <input id="code" name="code" required>
        </div>
        <button class="btn">Verify</button>
      </form>
    </div>
  </div>
</body>
</html>
