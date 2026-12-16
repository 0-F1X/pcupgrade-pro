<?php
require_once __DIR__ . '/site.php';
$pageTitle       = $pageTitle ?? SITE_NAME;
$metaDescription = $metaDescription ?? __('PCUPGRADE PRO : matériels informatiques professionnels et mobilier de bureau à Madagascar. Devis rapide sur WhatsApp.');
$activeNav       = $activeNav ?? '';
$ogImage         = $ogImage ?? 'assets/img/logo.jpg';
$flags = [
    'fr' => '<svg class="flag" preserveAspectRatio="xMidYMid slice" viewBox="0 0 3 2" width="20" height="14" aria-hidden="true"><rect width="1" height="2" fill="#0055A4"/><rect x="1" width="1" height="2" fill="#fff"/><rect x="2" width="1" height="2" fill="#EF4135"/></svg>',
    'en' => '<svg class="flag" preserveAspectRatio="xMidYMid slice" viewBox="0 0 60 40" width="20" height="14" aria-hidden="true"><rect width="60" height="40" fill="#012169"/><path d="M0 0l60 40M60 0L0 40" stroke="#fff" stroke-width="8"/><path d="M0 0l60 40M60 0L0 40" stroke="#C8102E" stroke-width="3"/><path d="M30 0v40M0 20h60" stroke="#fff" stroke-width="13"/><path d="M30 0v40M0 20h60" stroke="#C8102E" stroke-width="8"/></svg>',
];
$navItems = [
    'home'     => ['index.php',    __('Accueil'),      'bi-house'],
    'products' => ['produits.php', __('Nos produits'), 'bi-grid'],
    'contact'  => ['contact.php',  __('Contact'),      'bi-chat-dots'],
];
?>
<!doctype html>
<html lang="<?= e(current_lang()) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
  <meta name="description" content="<?= e($metaDescription) ?>">
  <meta name="theme-color" content="#08233d">
  <meta property="og:title" content="<?= e($pageTitle) ?> | <?= e(SITE_NAME) ?>">
  <meta property="og:description" content="<?= e($metaDescription) ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon-32.png">
  <link rel="icon" type="image/png" sizes="192x192" href="assets/img/favicon-192.png">
  <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/css/glightbox.min.css" rel="stylesheet">
  <link href="<?= e(asset_v('assets/css/site.css')) ?>" rel="stylesheet">
  <?= $headExtra ?? '' ?>
</head>
<body class="pc-site" data-wa="<?= e(SITE_WA) ?>" data-mail="<?= e(SITE_MAIL) ?>" data-lang="<?= e(current_lang()) ?>">
<script>window.PC_T = <?= json_encode(js_texts(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>

<div class="pc-topbar d-none d-md-block">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="d-flex gap-4">
      <a href="tel:+<?= e(SITE_WA) ?>"><i class="bi bi-telephone"></i> <?= e(SITE_PHONE_LABEL) ?></a>
      <a href="mailto:<?= e(SITE_MAIL) ?>"><i class="bi bi-envelope"></i> <?= e(SITE_MAIL) ?></a>
    </div>
    <span><i class="bi bi-lightning-charge-fill text-warning"></i> <?= t('Devis rapide sur WhatsApp') ?></span>
  </div>
</div>

<header class="pc-nav">
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand pc-brand" href="index.php" aria-label="<?= t('%s, accueil', SITE_NAME) ?>">
        <img src="assets/img/logo-sm.jpg" width="44" height="44" alt="">
        <span class="wm"><b>PC</b> UPGRADE<i></i><em>pro</em></span>
      </a>
      <button type="button" class="pc-cart-btn ms-auto ms-lg-3 me-2 me-lg-0 order-lg-last" data-cart-open aria-label="<?= t('Voir le panier') ?>" title="<?= t('Voir le panier') ?>"><i class="bi bi-cart3" aria-hidden="true"></i><span class="pc-cart-count" hidden>0</span></button>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="<?= t('Ouvrir le menu') ?>"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
          <?php foreach ($navItems as $key => [$href, $label, $icon]): ?>
            <li class="nav-item"><a class="nav-link<?= $activeNav === $key ? ' active' : '' ?>" href="<?= e($href) ?>"<?= $activeNav === $key ? ' aria-current="page"' : '' ?>><i class="bi <?= e($icon) ?> me-2" aria-hidden="true"></i><?= e($label) ?></a></li>
          <?php endforeach; ?>
          <li class="nav-item ms-lg-3 mt-3 mt-lg-0"><a class="btn btn-pc-wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-2"></i><?= t('Devis WhatsApp') ?></a></li>
          <li class="nav-item ms-lg-2 mt-3 mt-lg-0">
            <div class="pc-lang" role="group" aria-label="<?= t('Langue') ?>">
              <?php foreach (SITE_LANGS as $code => $label): ?><a href="<?= e(lang_url($code)) ?>" hreflang="<?= e($code) ?>" lang="<?= e($code) ?>" class="<?= current_lang() === $code ? 'on' : '' ?>"<?= current_lang() === $code ? ' aria-current="true"' : '' ?> title="<?= t($code === 'fr' ? 'Passer en français' : 'Passer en anglais') ?>"><?= $flags[$code] ?? '' ?><span><?= e($label) ?></span></a><?php endforeach; ?>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>
<main id="contenu">
