<?php
require_once __DIR__ . '/../config/config.php';

if (empty($_SESSION['admin_id'])) {
    redirect('index.php');
}
// Déconnexion automatique après 2 h d'inactivité
if (time() - (int)($_SESSION['last_seen'] ?? 0) > 7200) {
    $_SESSION = [];
    session_destroy();
    redirect('index.php');
}
$_SESSION['last_seen'] = time();
header('Cache-Control: no-store');
