<?php
require_once __DIR__ . '/site.php';
$adminTitle  = $adminTitle ?? 'Administration';
$adminActive = $adminActive ?? '';
$adminNav = [
    'dashboard'  => ['dashboard.php',  'Tableau de bord', 'bi-speedometer2'],
    'stats'      => ['statistiques.php', 'Statistiques',    'bi-bar-chart-line'],
    'produits'   => ['produits.php',   'Produits',        'bi-box-seam'],
    'categories' => ['categories.php', 'Catégories',      'bi-tags'],
    'infos'      => ['infos.php',      'Informations',    'bi-info-circle'],
    'password'   => ['password.php',   'Mot de passe',    'bi-shield-lock'],
];
$av = static function (string $f): string { $p = __DIR__ . '/../' . $f; return '../' . $f . '?v=' . (is_file($p) ? filemtime($p) : 1); };
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($adminTitle) ?> | Administration <?= e(SITE_NAME) ?></title>
  <link rel="icon" type="image/png" sizes="32x32" href="../assets/img/favicon-32.png">
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= e($av('assets/css/admin.css')) ?>" rel="stylesheet">
</head>
<body class="adm">
<div class="adm-shell">
  <aside class="adm-side offcanvas-lg offcanvas-start" tabindex="-1" id="admSide" aria-label="Menu d'administration">
    <div class="adm-side-head">
      <a class="adm-brand" href="dashboard.php">
        <img src="../assets/img/logo-sm.jpg" width="40" height="40" alt="">
        <span class="wm"><b>PC</b> UPGRADE<i></i><em>pro</em></span>
      </a>
      <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#admSide" aria-label="Fermer"></button>
    </div>
    <nav class="adm-nav">
      <small>Menu</small>
      <?php foreach ($adminNav as $key => [$href, $label, $icon]): ?>
        <a href="<?= e($href) ?>" class="<?= $adminActive === $key ? 'active' : '' ?>"><i class="bi <?= e($icon) ?>"></i><?= e($label) ?></a>
      <?php endforeach; ?>
      <small>Site</small>
      <a href="../index.php" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i>Voir le site</a>
      <a href="../produits.php" target="_blank" rel="noopener"><i class="bi bi-grid"></i>Voir le catalogue</a>
    </nav>
    <div class="adm-user">
      <span class="adm-avatar"><?= e(mb_strtoupper(mb_substr((string)($_SESSION['admin_nom'] ?? 'A'), 0, 1))) ?></span>
      <div class="adm-user-name"><strong><?= e($_SESSION['admin_nom'] ?? 'Admin') ?></strong><small>Administrateur</small></div>
      <form method="post" action="logout.php"><?= csrf_field() ?><button class="adm-logout" title="Se déconnecter" aria-label="Se déconnecter"><i class="bi bi-box-arrow-right"></i></button></form>
    </div>
  </aside>

  <div class="adm-main">
    <header class="adm-top">
      <button class="btn adm-burger d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#admSide" aria-controls="admSide" aria-label="Ouvrir le menu"><i class="bi bi-list"></i></button>
      <div class="adm-crumb"><span>Administration</span><i class="bi bi-chevron-right"></i><strong><?= e($adminTitle) ?></strong></div>
      <a class="btn btn-sm btn-adm-ghost ms-auto d-none d-sm-inline-flex" href="../index.php" target="_blank" rel="noopener"><i class="bi bi-eye me-2"></i>Voir le site</a>
    </header>
    <main class="adm-content">
<?php foreach (flashes() as [$type, $message]): ?>
      <div class="alert alert-<?= e($type) ?> adm-alert d-flex align-items-center gap-2" role="alert"><i class="bi <?= $type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' ?>"></i><span><?= e($message) ?></span></div>
<?php endforeach; ?>
