<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/site.php';

$pageTitle       = __('Nos produits');
$metaDescription = __('Catalogue PCUPGRADE PRO : ordinateurs, matériels informatiques et mobilier de bureau. Recherchez, filtrez et demandez un devis sur WhatsApp.');
$activeNav       = 'products';
$perPage         = 12;

$categories = db()->query(
    'SELECT c.id, c.nom, COUNT(p.id) AS total
     FROM categories c
     LEFT JOIN produits p ON p.categorie_id = c.id AND p.visible = 1
     GROUP BY c.id, c.nom
     ORDER BY c.nom'
)->fetchAll();

$categoryId = (int)(filter_input(INPUT_GET, 'categorie', FILTER_VALIDATE_INT) ?: 0);
$q          = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 80);
$page       = max(1, (int)(filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1));

// Tri : liste blanche, jamais de valeur du visiteur dans le SQL
$tris = [
    'recent'    => [__('Plus récents'),        'p.created_at DESC'],
    'prix_asc'  => [__('Prix croissant'),      'p.prix IS NULL, p.prix ASC, p.created_at DESC'],
    'prix_desc' => [__('Prix décroissant'),    'p.prix IS NULL, p.prix DESC, p.created_at DESC'],
    'nom'       => [__('Nom (A à Z)'),         'p.nom ASC'],
];
$tri = (string)($_GET['tri'] ?? 'recent');
if (!isset($tris[$tri])) $tri = 'recent';

$where  = ['p.visible = 1'];
$params = [];
if ($categoryId) {
    $where[]  = 'p.categorie_id = ?';
    $params[] = $categoryId;
}
if ($q !== '') {
    $where[]  = '(p.nom LIKE ? OR p.description LIKE ?)';
    $like     = '%' . addcslashes($q, '%_\\') . '%';
    $params[] = $like;
    $params[] = $like;
}
$whereSql = implode(' AND ', $where);

$countStmt = db()->prepare("SELECT COUNT(*) FROM produits p WHERE $whereSql");
$countStmt->execute($params);
$total  = (int)$countStmt->fetchColumn();
$pages  = max(1, (int)ceil($total / $perPage));
$page   = min($page, $pages);
$offset = ($page - 1) * $perPage;
$orderSql = $tris[$tri][1];

$stmt = db()->prepare(
    "SELECT p.*, c.nom AS categorie FROM produits p
     LEFT JOIN categories c ON c.id = p.categorie_id
     WHERE $whereSql ORDER BY $orderSql LIMIT $perPage OFFSET $offset"
);
$stmt->execute($params);
$products = $stmt->fetchAll();

$totalAll = array_sum(array_map(fn($c) => (int)$c['total'], $categories));

// Construit une adresse en conservant catégorie, recherche et tri
$url = function (array $over = []) use ($categoryId, $q, $tri) {
    $p = array_merge(['categorie' => $categoryId ?: null, 'q' => $q !== '' ? $q : null, 'tri' => $tri !== 'recent' ? $tri : null, 'page' => null], $over);
    $p = array_filter($p, function ($v) { return $v !== null && $v !== '' && $v !== 0; });
    return 'produits.php' . ($p ? '?' . http_build_query($p) : '');
};

require __DIR__ . '/includes/header.php';
?>

<section class="pc-page-head">
  <div class="container">
    <nav aria-label="<?= t("Fil d'Ariane") ?>"><ol class="pc-crumb"><li><a href="index.php"><?= t('Accueil') ?></a></li><li aria-current="page"><?= t('Nos produits') ?></li></ol></nav>
    <h1 data-aos="fade-up"><?= t('Nos produits') ?></h1>
    <p data-aos="fade-up" data-aos-delay="80"><?= t('Matériels informatiques et mobilier de bureau professionnels. Ouvrez une fiche ou demandez directement un devis.') ?></p>
  </div>
</section>

<section class="pc-section pt-4">
  <div class="container">

    <form method="get" action="produits.php" class="pc-filterbar" id="filtres">
      <?php if ($categoryId): ?><input type="hidden" name="categorie" value="<?= $categoryId ?>"><?php endif; ?>
      <div class="pc-search">
        <i class="bi bi-search"></i>
        <input type="search" name="q" maxlength="80" placeholder="<?= t('Rechercher un produit…') ?>" value="<?= e($q) ?>" aria-label="<?= t('Rechercher un produit') ?>">
        <?php if ($q !== ''): ?><a href="<?= e($url(['q' => null])) ?>" class="pc-clear" aria-label="<?= t('Effacer la recherche') ?>"><i class="bi bi-x-lg"></i></a><?php endif; ?>
      </div>
      <div class="pc-sort">
        <label for="tri" class="visually-hidden"><?= t('Trier') ?></label>
        <i class="bi bi-sort-down"></i>
        <select name="tri" id="tri" data-autosubmit>
          <?php foreach ($tris as $key => [$label]): ?>
            <option value="<?= e($key) ?>"<?= $tri === $key ? ' selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-pc-red pc-search-btn" aria-label="<?= t('Rechercher') ?>" title="<?= t('Rechercher') ?>"><i class="bi bi-search" aria-hidden="true"></i></button>
    </form>

    <div class="pc-chips" role="list" aria-label="<?= t('Catégories') ?>">
      <a role="listitem" class="pc-chip-f<?= !$categoryId ? ' active' : '' ?>" href="<?= e($url(['categorie' => null])) ?>"><i class="bi bi-grid-fill"></i> <?= t('Tout') ?> <span><?= $totalAll ?></span></a>
      <?php foreach ($categories as $c): ?>
        <a role="listitem" class="pc-chip-f<?= $categoryId === (int)$c['id'] ? ' active' : '' ?>" href="<?= e($url(['categorie' => (int)$c['id']])) ?>"><i class="bi <?= e(cat_icon($c['nom'])) ?>"></i> <?= e(__($c['nom'])) ?> <span><?= (int)$c['total'] ?></span></a>
      <?php endforeach; ?>
    </div>

    <p class="pc-count"><strong><?= $total ?></strong> <?= t($total > 1 ? 'produits' : 'produit') ?><?= $q !== '' ? t(' pour « %s »', $q) : '' ?></p>

    <div class="row g-3 g-lg-4">
      <?php foreach ($products as $i => $product): ?>
        <div class="col-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="<?= ($i % 4) * 60 ?>"><?php require __DIR__ . '/includes/product-card.php'; ?></div>
      <?php endforeach; ?>
      <?php if (!$products): ?>
        <div class="col-12">
          <div class="pc-empty">
            <i class="bi bi-search"></i>
            <p><?= t('Aucun produit ne correspond à votre recherche pour le moment.') ?></p>
            <a class="btn btn-pc-wa" href="<?= e(wa_link('', __('Bonjour %s, je cherche un produit%s.', SITE_NAME, $q !== '' ? __(' : %s', $q) : ''))) ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-2"></i><?= t('Demander ce produit') ?></a>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <?php if ($pages > 1): ?>
      <nav class="mt-5" aria-label="<?= t('Pagination') ?>">
        <ul class="pagination pc-pagination justify-content-center flex-wrap">
          <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>"><a class="page-link" href="<?= e($url(['page' => $page > 2 ? $page - 1 : null])) ?>" aria-label="<?= t('Page précédente') ?>"><i class="bi bi-chevron-left"></i></a></li>
          <?php for ($i = 1; $i <= $pages; $i++): ?>
            <li class="page-item<?= $i === $page ? ' active' : '' ?>"><a class="page-link" href="<?= e($url(['page' => $i > 1 ? $i : null])) ?>"><?= $i ?></a></li>
          <?php endfor; ?>
          <li class="page-item<?= $page >= $pages ? ' disabled' : '' ?>"><a class="page-link" href="<?= e($url(['page' => $page + 1])) ?>" aria-label="<?= t('Page suivante') ?>"><i class="bi bi-chevron-right"></i></a></li>
        </ul>
      </nav>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
