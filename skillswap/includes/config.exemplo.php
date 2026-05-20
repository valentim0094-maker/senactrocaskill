<?php
// ============================================================
// config.exemplo.php — Copie este arquivo para config.php
// e preencha com suas credenciais locais
// ============================================================

define('DB_HOST',    'localhost');
define('DB_NAME',    'skillswap');
define('DB_USER',    'root');       // seu usuário MySQL
define('DB_PASS',    '');           // sua senha MySQL
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME', 'SkillSwap');
define('SITE_URL',  'http://localhost/skillswap');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die('Erro de conexão: ' . $e->getMessage());
}
