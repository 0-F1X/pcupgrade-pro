
<?php
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Nos produits';

$categories = db()->query("SELECT * FROM categories ORDER BY nom")->fetchAll();

$categoryId = filter_input(INPUT_GET, 'categorie', FILTER_VALIDATE_INT);

$sql = "SELECT p.*, c.nom AS categorie FROM produits p LEFT JOIN categories c ON c.id=p.categorie_id WHERE p.visible=1";

$params = [];

if ($categoryId) {
    $sql .= " AND p.categorie_id=?";
    $params[] = $categoryId;
}

$sql .= " ORDER BY p.created_at DESC";

$stmt = db()->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<section class="page-heading">
    <div class="container py-5">
        <span class="eyebrow">CATALOGUE</span>
        <h1 class="fw-bold mt-2">Nos produits</h1>
        <p class="text-secondary mb-0">
            Découvrez notre sélection de matériels informatiques et de mobilier professionnel.
        </p>
    </div>
</section>

<section class="container py-4">

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a class="filter-chip" href="produits.php">Tout</a>

        <?php foreach ($categories as $c): ?>
            <a class="filter-chip" href="produits.php?categorie=<?= (int)$c['id'] ?>">
                <?= e($c['nom']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- CARROUSEL DE PRODUITS -->
    <?php
    $carouselProducts = $products;
    require __DIR__ . '/includes/product-carousel.php';
    ?>

    <!-- GRILLE CLASSIQUE DES PRODUITS -->
    <div class="row g-4">

        <?php foreach ($products as $product): ?>
            <div class="col-sm-6 col-lg-4">
                <?php require __DIR__ . '/includes/product-card.php'; ?>
            </div>
        <?php endforeach; ?>

        <?php if (!$products): ?>
            <div class="col-12">
                <div class="empty-state">
                    Aucun produit à afficher dans cette catégorie pour le moment.
                </div>
            </div>
        <?php endif; ?>

    </div>

</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
