<?php
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) {
        try {
            $pdo->query('SELECT 1');
            return $pdo;
        } catch (PDOException $e) {
            $pdo = null;
        }
    }
    $host = getenv('DB_HOST') ?: 'db';
    $user = getenv('DB_USER') ?: 'app';
    $pass = getenv('DB_PASS') ?: 'apppw';
    $name = getenv('DB_NAME') ?: 'carthago_legacy';
    $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";
    $last = null;
    for ($i = 0; $i < 30; $i++) {
        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 5,
            ]);
            return $pdo;
        } catch (PDOException $e) {
            $last = $e;
            error_log("[db.php] connexion MySQL echouee (tentative " . ($i + 1) . "/30) : " . $e->getMessage());
            sleep(2);
        }
    }
    error_log("[db.php] base de donnees indisponible apres 30 tentatives : " . $last->getMessage());
    http_response_code(500);
    die('Base de donnees indisponible.');
}
