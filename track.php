<?php
/* Enregistre un clic « WhatsApp » ou « e-mail » (appelé en arrière-plan par assets/js/site.js). */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/stats.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { http_response_code(405); exit; }
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && parse_url($origin, PHP_URL_HOST) !== strtok((string)($_SERVER['HTTP_HOST'] ?? ''), ':')) { http_response_code(403); exit; }

$canal  = (string)($_POST['canal'] ?? '');
$type   = (string)($_POST['type'] ?? 'contact');
$source = (string)($_POST['source'] ?? 'bouton');
if (!isset(EVENT_CANALS[$canal]) || !isset(EVENT_TYPES[$type]) || !isset(EVENT_SOURCES[$source])) { http_response_code(400); exit; }

// Anti-abus : une demande toutes les 2 secondes et 60 au maximum par visiteur
$now = time();
if ($now - (int)($_SESSION['trk_last'] ?? 0) < 2 || (int)($_SESSION['trk_n'] ?? 0) >= 60) { http_response_code(204); exit; }
$_SESSION['trk_last'] = $now;
$_SESSION['trk_n'] = (int)($_SESSION['trk_n'] ?? 0) + 1;

$page = preg_replace('/[^A-Za-z0-9._-]/', '', (string)($_POST['page'] ?? ''));
$pid  = filter_var($_POST['produit'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
try { event_record($canal, $type, $pid ?: null, $source, (string)$page); } catch (Throwable $t) { error_log('track.php : ' . $t->getMessage()); }
http_response_code(204);
