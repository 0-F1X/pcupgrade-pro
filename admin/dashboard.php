<?php
require __DIR__ . '/auth.php';

$count   = (int)db()->query('SELECT COUNT(*) FROM produits')->fetchColumn();
$visible = (int)db()->query('SELECT COUNT(*) FROM produits WHERE visible = 1')->fetchColumn();
$cats    = (int)db()->query('SELECT COUNT(*) FROM categories')->fetchColumn();

$recent = db()->query(
    'SELECT p.id, p.nom, p.prix, p.image, p.visible, c.nom AS categorie
     FROM produits p LEFT JOIN categories c ON c.id = p.categorie_id
     ORDER BY p.created_at DESC, p.id DESC LIMIT 6'
)->fetchAll();
$sansPrix  = (int)db()->query('SELECT COUNT(*) FROM produits WHERE prix IS NULL')->fetchColumn();
$sansPhoto = (int)db()->query("SELECT COUNT(*) FROM produits WHERE image IS NULL OR image = ''")->fetchColumn();

$adminTitle  = 'Tableau de bord';
$adminActive = 'dashboard';
require __DIR__ . '/../includes/admin-header.php';
?>
<div class="adm-pagehead">
  <div>
    <span class="adm-eyebrow">Administration</span>
    <h1>Bonjour <?= e($_SESSION['admin_nom'] ?? '') ?> 👋</h1>
    <p>Gérez simplement les produits affichés sur votre site.</p>
  </div>
  <a href="produits.php#formulaire" class="btn btn-adm-red"><i class="bi bi-plus-lg me-2"></i>Ajouter un produit</a>
</div>

<div class="row g-3 mb-4">
  <?php foreach ([
    ['Total produits', $count,           'bi-box-seam',    'blue'],
    ['Visibles',       $visible,         'bi-eye',         'green'],
    ['Masqués',        $count - $visible,'bi-eye-slash',   'gray'],
    ['Catégories',     $cats,            'bi-tags',        'red'],
  ] as [$label, $val, $icon, $tone]): ?>
    <div class="col-6 col-xl-3"><div class="adm-stat <?= $tone ?>"><span class="adm-stat-ico"><i class="bi <?= $icon ?>"></i></span><div><small><?= e($label) ?></small><strong><?= (int)$val ?></strong></div></div></div>
  <?php endforeach; ?>
</div>

<div class="row g-4">
  <div class="col-xl-8">
    <section class="adm-card">
      <div class="adm-card-head"><h2>Derniers produits</h2><a href="produits.php" class="adm-link">Tout voir <i class="bi bi-arrow-right"></i></a></div>
      <?php if ($recent): ?>
      <div class="table-responsive">
        <table class="table adm-table align-middle mb-0">
          <tbody>
          <?php foreach ($recent as $p): ?>
            <tr>
              <td style="width:64px"><?php if ($p['image']): ?><img class="adm-thumb" src="../uploads/produits/<?= e($p['image']) ?>" alt=""><?php else: ?><span class="adm-thumb ph"><i class="bi bi-image"></i></span><?php endif; ?></td>
              <td><strong class="d-block"><?= e($p['nom']) ?></strong><small class="text-secondary"><?= e($p['categorie'] ?? 'Sans catégorie') ?></small><small class="d-md-none d-block fw-semibold mt-1"><?= e(price_label($p['prix'])) ?></small></td>
              <td class="text-nowrap fw-semibold d-none d-md-table-cell"><?= e(price_label($p['prix'])) ?></td>
              <td class="d-none d-md-table-cell"><?= $p['visible'] ? '<span class="adm-badge ok">Visible</span>' : '<span class="adm-badge off">Masqué</span>' ?></td>
              <td class="text-end"><a class="btn btn-sm btn-adm-ghost" href="produits.php?edit=<?= (int)$p['id'] ?>#formulaire"><i class="bi bi-pencil"></i><span class="visually-hidden">Modifier</span></a></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
        <div class="adm-empty"><i class="bi bi-box-seam"></i><p>Aucun produit pour le moment.</p><a href="produits.php#formulaire" class="btn btn-adm-red btn-sm">Ajouter le premier produit</a></div>
      <?php endif; ?>
    </section>
  </div>
  <div class="col-xl-4">
    <section class="adm-card mb-4">
      <div class="adm-card-head"><h2>Raccourcis</h2></div>
      <div class="adm-quick">
        <a href="statistiques.php"><i class="bi bi-bar-chart-line"></i>Voir les statistiques</a>
        <a href="produits.php"><i class="bi bi-box-seam"></i>Gérer les produits</a>
        <a href="categories.php"><i class="bi bi-tags"></i>Gérer les catégories</a>
        <a href="../produits.php" target="_blank" rel="noopener"><i class="bi bi-grid"></i>Voir le catalogue</a>
        <a href="password.php"><i class="bi bi-shield-lock"></i>Changer le mot de passe</a>
      </div>
    </section>
    <?php if ($sansPrix || $sansPhoto): ?>
    <section class="adm-card">
      <div class="adm-card-head"><h2>À compléter</h2></div>
      <ul class="adm-todo">
        <?php if ($sansPhoto): ?><li><i class="bi bi-image"></i><span><strong><?= $sansPhoto ?></strong> produit<?= $sansPhoto > 1 ? 's' : '' ?> sans photo</span></li><?php endif; ?>
        <?php if ($sansPrix): ?><li><i class="bi bi-cash-coin"></i><span><strong><?= $sansPrix ?></strong> produit<?= $sansPrix > 1 ? 's' : '' ?> sans prix (« Nous contacter »)</span></li><?php endif; ?>
      </ul>
    </section>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
