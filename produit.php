<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/site.php';

$activeNav = 'products';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$stmt = db()->prepare(
    'SELECT p.*, c.nom AS categorie FROM produits p
     LEFT JOIN categories c ON c.id = p.categorie_id
     WHERE p.id = ? AND p.visible = 1'
);
$stmt->execute([$id ?: 0]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    $pageTitle = __('Produit introuvable');
    require __DIR__ . '/includes/header.php';
    echo '<section class="pc-section"><div class="container"><div class="pc-empty"><i class="bi bi-emoji-frown"></i><h1 class="h3">' . t('Produit introuvable') . '</h1><p>' . t("Ce produit n'existe pas ou n'est plus disponible.") . '</p><a class="btn btn-pc-red" href="produits.php">' . t('Retour au catalogue') . '</a></div></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$related = [];
if ($product['categorie_id']) {
    $rel = db()->prepare(
        'SELECT p.*, c.nom AS categorie FROM produits p
         LEFT JOIN categories c ON c.id = p.categorie_id
         WHERE p.visible = 1 AND p.categorie_id = ? AND p.id <> ?
         ORDER BY p.created_at DESC LIMIT 8'
    );
    $rel->execute([$product['categorie_id'], $product['id']]);
    $related = $rel->fetchAll();
}

$current         = $product;
$pageTitle       = $product['nom'];
$metaDescription = excerpt((string)$product['description']) ?: __('Découvrez %s chez %s.', $product['nom'], SITE_NAME);
$ogImage         = $product['image'] ? img_url($product['image']) : 'assets/img/logo.jpg';
$hasPrice        = $product['prix'] !== null && $product['prix'] !== '';

// Données structurées pour les moteurs de recherche
$jsonLd = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Product',
    'name'        => $product['nom'],
    'description' => $metaDescription,
    'sku'         => product_ref((int)$product['id']),
    'category'    => $product['categorie'] ?? null,
];
if ($hasPrice) {
    $jsonLd['offers'] = ['@type' => 'Offer', 'priceCurrency' => 'MGA', 'price' => (string)(int)$product['prix'], 'availability' => 'https://schema.org/InStock'];
}
$headExtra = '<script type="application/ld+json">' . json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) . '</script>';

require __DIR__ . '/includes/header.php';
?>

<section class="pc-page-head slim">
  <div class="container">
    <nav aria-label="<?= t("Fil d'Ariane") ?>">
      <ol class="pc-crumb">
        <li><a href="index.php"><?= t('Accueil') ?></a></li>
        <li><a href="produits.php"><?= t('Nos produits') ?></a></li>
        <?php if ($product['categorie_id']): ?><li><a href="produits.php?categorie=<?= (int)$product['categorie_id'] ?>"><?= e(__($product['categorie'])) ?></a></li><?php endif; ?>
        <li aria-current="page"><?= e($product['nom']) ?></li>
      </ol>
    </nav>
  </div>
</section>

<section class="pc-section pt-4">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-6" data-aos="fade-right">
        <div class="pc-gallery">
          <?php if ($product['image']): ?>
            <a href="<?= e(img_url($product['image'])) ?>" class="glightbox" data-gallery="produit" data-title="<?= e($product['nom']) ?>" aria-label="<?= t('Agrandir la photo') ?>">
              <img src="<?= e(img_url($product['image'])) ?>" alt="<?= e($product['nom']) ?>">
              <span class="pc-zoom"><i class="bi bi-arrows-fullscreen"></i></span>
            </a>
          <?php else: ?>
            <span class="pc-ph big"><i class="bi bi-box-seam"></i></span>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-6" data-aos="fade-left">
        <div class="d-flex flex-wrap gap-2 mb-3">
          <span class="pc-badge static"><?= e(__($product['categorie'] ?? 'Produit')) ?></span>
          <span class="pc-ref"><?= t('Réf. %s', product_ref((int)$product['id'])) ?></span>
        </div>
        <h1 class="pc-product-title"><?= e($product['nom']) ?></h1>
        <div class="pc-detail-price<?= $hasPrice ? '' : ' on-request' ?>"><?= e(price_text($product['prix'], 'Prix sur demande')) ?></div>

        <?php if (trim((string)$product['description']) !== ''): ?>
          <p class="pc-desc"><?= nl2br(e($product['description'])) ?></p>
        <?php endif; ?>

        <div class="d-grid mt-4">
          <a class="btn btn-pc-red btn-lg"<?= order_attrs($product) ?>><i class="bi bi-cart-plus me-2"></i><?= t('Ajouter au panier') ?></a>
          <small class="text-muted text-center mt-2"><i class="bi bi-truck"></i> <?= t('Frais coursier : %s', ariary(FRAIS_COURSIER)) ?></small>
        </div>
        <div class="d-grid gap-2 d-sm-flex mt-2">
          <a class="btn btn-pc-ghost btn-lg flex-sm-grow-1" data-product="<?= (int)$product['id'] ?>" href="<?= e(wa_link($product['nom'])) ?>" target="_blank" rel="noopener"><i class="bi bi-file-earmark-text me-2"></i><?= t('Demander un devis') ?></a>
          <a class="btn btn-pc-ghost btn-lg" href="tel:+<?= e(SITE_WA) ?>"><i class="bi bi-telephone me-2"></i><?= t('Appeler') ?></a>
        </div>
        <div class="d-flex flex-wrap gap-3 mt-3 small">
          <a class="pc-link" data-product="<?= (int)$product['id'] ?>" href="mailto:<?= e(SITE_MAIL) ?>?subject=<?= rawurlencode(__('Demande de devis : %s', $product['nom'])) ?>"><i class="bi bi-envelope"></i> <?= t('Écrire par e-mail') ?></a>
          <button type="button" class="pc-link btn-reset" data-share data-title="<?= e($product['nom']) ?>"><i class="bi bi-share"></i> <span><?= t('Partager') ?></span></button>
        </div>

        <ul class="pc-assure">
          <li><i class="bi bi-check-circle-fill"></i> <?= t('Prix et disponibilité confirmés par notre équipe') ?></li>
          <li><i class="bi bi-check-circle-fill"></i> <?= t('Réponse rapide sur WhatsApp') ?></li>
          <li><i class="bi bi-check-circle-fill"></i> <?= t("Conseils pour choisir l'équipement adapté") ?></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?php if ($related): ?>
  <?php $carouselProducts = $related; $carouselTitle = 'Dans la même catégorie'; $carouselEyebrow = 'Vous aimerez aussi'; require __DIR__ . '/includes/product-carousel.php'; ?>
<?php endif; ?>

<!-- Barre d'action fixe sur téléphone -->
<div class="pc-sticky-cta d-lg-none">
  <div class="pc-sticky-info"><strong><?= e(price_text($current['prix'], 'Prix sur demande')) ?></strong><small><?= e(excerpt($current['nom'], 28)) ?></small></div>
  <a class="btn btn-pc-red"<?= order_attrs($current) ?>><i class="bi bi-cart-plus me-2"></i><?= t('Ajouter') ?></a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
