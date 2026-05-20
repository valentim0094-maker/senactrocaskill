<?php
// ============================================================
// logout.php - Destroi a sessão e redireciona
// ============================================================
require_once __DIR__ . '/includes/config.php';

$_SESSION = [];
session_destroy();

header('Location: login.php?msg=logout');
exit;
