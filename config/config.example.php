<?php
declare(strict_types=1);

/* ===== Réglages : copiez config.example.php en config.php puis adaptez ===== */
define('APP_DEBUG', true);                 // mettre false une fois le site en ligne
define('DB_HOST', 'localhost');
define('DB_NAME', 'pcupgrade_pro');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_NAME', 'PCUPGRADE PRO');
define('WHATSAPP_NUMBER', '261XXXXXXXXX'); // format international, sans + ni espaces
define('SHOP_EMAIL', '');                  // facultatif
define('SHOP_ADDRESS', '');                // facultatif
define('SHOP_HOURS', '');                  // facultatif, ex. « Lun–Sam, 8h–18h »

/* ===== Erreurs ===== */
error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');

/* ===== En-têtes de sécurité ===== */
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

/* ===== Session sécurisée ===== */
if (session_status() !== PHP_SESSION_ACTIVE) {
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/* ===== Base de données ===== */
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

/* ===== Aides d'affichage ===== */
function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function price_label($prix, string $fallback = 'Nous contacter'): string {
    if ($prix === null || $prix === '') {
        return $fallback;
    }
    return number_format((float)$prix, 0, ',', "\u{00A0}") . ' Ar';
}

function excerpt(string $text, int $max = 150): string {
    $text = trim((string)preg_replace('/\s+/', ' ', $text));
    return mb_strlen($text) > $max ? mb_substr($text, 0, $max - 1) . '…' : $text;
}

function whatsapp_link(string $productName = ''): string {
    $message = $productName !== ''
        ? 'Bonjour ' . SITE_NAME . ', je souhaite avoir des informations sur : ' . $productName
        : 'Bonjour ' . SITE_NAME . ', je souhaite avoir des informations sur vos produits.';
    return 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode($message);
}

/* ===== Sécurité des formulaires (CSRF) ===== */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void {
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals((string)($_SESSION['csrf'] ?? ''), $sent)) {
        http_response_code(400);
        exit('Requête refusée : jeton de sécurité expiré ou envoi trop volumineux. Revenez en arrière, rechargez la page et réessayez.');
    }
}

/* ===== Messages flash (admin) ===== */
function flash(string $type, string $message): void {
    $_SESSION['flash'][] = [$type, $message];
}

function flashes(): array {
    $all = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $all;
}

function redirect(string $to): void {
    header('Location: ' . $to);
    exit;
}

/* ===== Limitation des essais de connexion ===== */
function client_ip(): string {
    return (string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

function login_blocked(): bool {
    try {
        $s = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempted_at > (NOW() - INTERVAL 15 MINUTE)');
        $s->execute([client_ip()]);
        return (int)$s->fetchColumn() >= 5;
    } catch (Throwable $t) {
        error_log('login_attempts indisponible : ' . $t->getMessage());
        return false;
    }
}

function login_failed(): void {
    try {
        db()->prepare('INSERT INTO login_attempts (ip) VALUES (?)')->execute([client_ip()]);
        db()->exec('DELETE FROM login_attempts WHERE attempted_at < (NOW() - INTERVAL 1 DAY)');
    } catch (Throwable $t) {
        error_log('login_attempts indisponible : ' . $t->getMessage());
    }
}

function login_clear(): void {
    try {
        db()->prepare('DELETE FROM login_attempts WHERE ip = ?')->execute([client_ip()]);
    } catch (Throwable $t) {
        error_log('login_attempts indisponible : ' . $t->getMessage());
    }
}
