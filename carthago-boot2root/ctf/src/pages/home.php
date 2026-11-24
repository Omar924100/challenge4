<?php
session_start();
if (empty($_SESSION['user'])) { header('Location: index.php'); exit; }
$me = htmlspecialchars($_SESSION['user']);
$role = htmlspecialchars($_SESSION['role'] ?? 'operator');
$ua = htmlspecialchars($_SESSION['last_ua'] ?? '');
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><title>Carthago — Panneau</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="card wide">
  <h1>Carthago — panneau de gestion</h1>
  <p class="muted">Connecte : <code><?= $me ?></code> (<?= $role ?>) |
  <a href="index.php?logout=1">deconnexion</a></p>
  <h2>Pages du site</h2>
  <ul class="menu">
    <li><a href="panel.php?page=pages/home.php">Accueil du panneau</a></li>
    <li><a href="panel.php?page=pages/inventory.php">Inventaire 2019 (archive)</a></li>
    <li><a href="panel.php?page=pages/notes.php">Notes de migration</a></li>
  </ul>
  <h2>Derniere activite</h2>
  <p class="muted">User-Agent enregistre dans la session : <code><?= $ua ?: '(aucun)' ?></code></p>
  <p class="muted">Migration prevue 2027 — l'application ne doit pas exposer
  d'informations sensibles avant son remplacement.</p>
</div>
</body>
</html>
