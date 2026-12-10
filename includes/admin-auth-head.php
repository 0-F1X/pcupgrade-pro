<?php
require_once __DIR__ . '/site.php';
$authTitle = $authTitle ?? 'Administration';
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($authTitle) ?> | <?= e(SITE_NAME) ?></title>
  <link rel="icon" type="image/png" sizes="32x32" href="../assets/img/favicon-32.png">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/admin.css?v=<?= (int)@filemtime(__DIR__ . '/../assets/css/admin.css') ?>" rel="stylesheet">
</head>
<body class="adm adm-auth">
<div class="adm-auth-wrap">
  <section class="adm-auth-visual" aria-hidden="true">
    <div class="adm-auth-shape"></div>
    <img src="../assets/img/logo.jpg" alt="" width="280" height="280">
    <h2>Gérez votre catalogue<br>en toute simplicité.</h2>
    <p>Produits, catégories et photos, mis à jour en quelques clics.</p>
  </section>
  <section class="adm-auth-card">
    <a class="adm-brand dark" href="../index.php"><img src="../assets/img/logo-sm.jpg" width="42" height="42" alt=""><span class="wm"><b>PC</b> UPGRADE<i></i><em>pro</em></span></a>
