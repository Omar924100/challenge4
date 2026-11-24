<?php
session_start();
if (empty($_SESSION['user'])) { header('Location: index.php'); exit; }

// Journalisation de l'agent utilisateur dans la session
// (affiche dans le panneau "Derniere activite").
$_SESSION['last_ua'] = $_SERVER['HTTP_USER_AGENT'] ?? '';

$me = htmlspecialchars($_SESSION['user']);
$role = htmlspecialchars($_SESSION['role'] ?? 'operator');
$ua = htmlspecialchars($_SESSION['last_ua']);

// VULNERABILITE (LFI) : inclusion brute du parametre, aucun filtre, aucune allow-list.
// Les pages legitimes vivent dans pages/*.php ; n'importe quel chemin local peut
// toutefois etre inclus, y compris les fichiers de session PHP de /tmp.
$page = $_GET['page'] ?? 'pages/home.php';
if (!str_contains($page, "\0")) {
    include $page;
}

?>
