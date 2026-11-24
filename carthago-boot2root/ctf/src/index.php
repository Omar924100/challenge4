<?php
session_start();
require __DIR__ . '/db.php';
$err = '';
if (isset($_GET['logout'])) { session_destroy(); header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['u'] ?? '');
    $p = $_POST['p'] ?? '';
    $st = db()->prepare('SELECT * FROM users WHERE username = ? AND password_hash = MD5(?)');
    $st->execute([$u, $p]);
    $row = $st->fetch();
    if ($row) {
        session_regenerate_id(false);
        $_SESSION['user'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        header('Location: panel.php');
        exit;
    }
    $err = 'Identifiants invalides.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>Carthago — Connexion</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="card">
  <h1>Carthago</h1>
  <p class="muted">Console de gestion legacy — deploiement initial 2019</p>
  <?php if ($err): ?><p class="alert"><?= htmlspecialchars($err) ?></p><?php endif; ?>
  <form method="post" action="index.php">
    <label>Identifiant <input name="u" required autofocus></label>
    <label>Mot de passe <input name="p" type="password" required></label>
    <button>Se connecter</button>
  </form>
</div>
</body>
</html>
