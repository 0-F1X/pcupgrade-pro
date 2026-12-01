
<?php
require_once __DIR__ . '/config/config.php';

$pageTitle = 'Accueil';

$categories = db()->query("
    SELECT id, nom
    FROM categories
    ORDER BY nom
")->fetchAll();

$products = db()->query("
    SELECT p.*, c.nom AS categorie
    FROM produits p
    LEFT JOIN categories c ON c.id = p.categorie_id
    WHERE p.visible = 1
    ORDER BY p.created_at DESC
    LIMIT 6
")->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<!-- =====================================
     SECTION HERO / ACCUEIL
===================================== -->

<section class="hero">
  <div class="container py-5">
    <div class="row align-items-center g-5">

      <div class="col-lg-7">

        <span class="eyebrow">
          ÉQUIPEMENT PROFESSIONNEL
        </span>

        <h1 class="display-4 fw-bold mt-3">
          Équipez votre espace de travail avec
          <span class="brand-red">PCUPGRADE PRO.</span>
        </h1>

        <p class="lead text-secondary mt-3">
          Matériels informatiques professionnels et mobilier de bureau adaptés à vos besoins.
        </p>

        <div class="d-flex flex-wrap gap-3 mt-4">

          <a class="btn btn-red btn-lg" href="produits.php">
            Découvrir nos produits
          </a>

          <a class="btn btn-outline-dark btn-lg"
             href="<?= e(whatsapp_link()) ?>"
             target="_blank"
             rel="noopener">
            Nous contacter
          </a>

        </div>

      </div>

      <div class="col-lg-5">

        <div class="hero-visual">

          <div class="hero-label">
            PCUPGRADE PRO
          </div>

          <div class="hero-device">
            PRO<span>.</span>
          </div>

          <p class="mb-0 text-white-50">
            La technologie au service de votre activité.
          </p>

        </div>

      </div>

    </div>
  </div>
</section>


<!-- =====================================
     SECTION CATEGORIES
===================================== -->

<section class="container py-5">

  <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">

    <div>
      <span class="eyebrow">
        NOTRE CATALOGUE
      </span>

      <h2 class="section-title mt-2">
        Nos catégories
      </h2>
    </div>

    <a class="text-danger fw-semibold text-decoration-none"
       href="produits.php">
      Voir tous les produits →
    </a>

  </div>

  <div class="row g-3">

    <?php foreach ($categories as $category): ?>

      <div class="col-6 col-lg-3">

        <a class="category-tile"
           href="produits.php?categorie=<?= (int)$category['id'] ?>">

          <?= e($category['nom']) ?>

          <span>
            Explorer →
          </span>

        </a>

      </div>

    <?php endforeach; ?>


    <?php if (!$categories): ?>

      <div class="col-12">
        <p class="text-secondary">
          Les catégories seront bientôt disponibles.
        </p>
      </div>

    <?php endif; ?>

  </div>

</section>


<!-- =====================================
     SECTION PRODUITS / CARROUSEL
===================================== -->

<?php if (!empty($products)): ?>

  <?php
  $carouselProducts = $products;
  require __DIR__ . '/includes/product-carousel.php';
  ?>

<?php else: ?>

  <section class="container py-4">

    <div class="mb-4">

      <span class="eyebrow">
        SÉLECTION
      </span>

      <h2 class="section-title mt-2">
        Produits récents
      </h2>

    </div>

    <div class="empty-state">
      Le catalogue sera bientôt mis à jour.
    </div>

  </section>

<?php endif; ?>


<!-- =====================================
     SECTION CONTACT / WHATSAPP
===================================== -->

<section class="container py-5">

  <div class="contact-band">

    <div>

      <span class="eyebrow text-white-50">
        UN BESOIN PARTICULIER ?
      </span>

      <h2 class="fw-bold mt-2 mb-2">
        Parlons de votre projet.
      </h2>

      <p class="mb-0 text-white-50">
        Notre équipe peut vous orienter vers l'équipement adapté.
      </p>

    </div>

    <a class="btn btn-light btn-lg fw-semibold"
       href="<?= e(whatsapp_link()) ?>"
       target="_blank"
       rel="noopener">

      Contacter sur WhatsApp

    </a>

  </div>

</section>


<!-- =====================================
     FOOTER
===================================== -->

<?php require __DIR__ . '/includes/footer.php'; ?>
