<?php
require __DIR__ . '/auth.php';
$count = (int)db()->query('SELECT COUNT(*) FROM produits')->fetchColumn();
$visible = (int)db()->query('SELECT COUNT(*) FROM produits WHERE visible=1')->fetchColumn();
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tableau de bord</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../assets/css/style.css" rel="stylesheet"></head><body>
<nav class="navbar bg-white border-bottom"><div class="container"><a class="navbar-brand fw-bold" href="../index.php"><span class="brand-red">PC</span>UPGRADE PRO</a><a href="logout.php" class="btn btn-outline-dark btn-sm">Déconnexion</a></div></nav>
<div class="container py-5"><span class="eyebrow">ADMINISTRATION</span><h1 class="fw-bold mt-2">Bonjour <?= e($_SESSION['admin_nom'] ?? '') ?> 👋</h1><p class="text-secondary">Gérez simplement les produits affichés sur votre site.</p>
<div class="row g-3 my-4"><div class="col-md-4"><div class="admin-stat"><div class="text-secondary">Total produits</div><div class="display-5 fw-bold"><?= $count ?></div></div></div><div class="col-md-4"><div class="admin-stat"><div class="text-secondary">Produits visibles</div><div class="display-5 fw-bold"><?= $visible ?></div></div></div></div>
<a href="produits.php" class="btn btn-red">Gérer les produits</a> <a href="../produits.php" target="_blank" class="btn btn-outline-dark">Voir le catalogue</a>
</div></body></html>
