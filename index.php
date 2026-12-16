<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/site.php';

$pageTitle       = __("PC de grandes marques reconditionnés d'usine");
$metaDescription = __("PCUPGRADE PRO, filiale de PCUPGRADE Mada : PC de grandes marques (DELL, HP, LENOVO) reconditionnés d'usine à prix compétitif, à Antananarivo. Demandez un devis sur WhatsApp.");
$activeNav       = 'home';

$categories = db()->query(
    'SELECT c.id, c.nom, COUNT(p.id) AS total
     FROM categories c
     LEFT JOIN produits p ON p.categorie_id = c.id AND p.visible = 1
     GROUP BY c.id, c.nom
     ORDER BY total DESC, c.nom'
)->fetchAll();
$totalProduits = (int)db()->query('SELECT COUNT(*) FROM produits WHERE visible = 1')->fetchColumn();

$carouselProducts = db()->query(
    'SELECT p.*, c.nom AS categorie FROM produits p
     LEFT JOIN categories c ON c.id = p.categorie_id
     WHERE p.visible = 1 ORDER BY p.created_at DESC LIMIT 10'
)->fetchAll();
shuffle($carouselProducts); // ordre au hasard à chaque actualisation

require __DIR__ . '/includes/header.php';
?>

<!-- ===== Hero ===== -->
<section class="pc-hero">
  <div class="pc-hero-shapes" aria-hidden="true"><span></span><span></span><span></span></div>
  <div class="container position-relative">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <span class="pc-pill" data-aos="fade-up"><i class="bi bi-patch-check-fill"></i> <?= t("Reconditionnés d'usine") ?></span>
        <h1 class="pc-hero-title" data-aos="fade-up" data-aos-delay="80"><?= t('Des PC de grandes marques à prix') ?> <span><?= t('compétitif.') ?></span></h1>
        <p class="pc-hero-lead" data-aos="fade-up" data-aos-delay="160"><?= t("DELL, HP et LENOVO reconditionnés d'usine, ainsi que du matériel informatique et du mobilier de bureau. Choisissez dans le catalogue, puis demandez votre devis sur WhatsApp.") ?></p>
        <div class="d-flex flex-wrap gap-3 mb-5" data-aos="fade-up" data-aos-delay="240">
          <a class="btn btn-pc-light btn-lg" href="produits.php"><i class="bi bi-grid me-2"></i><?= t('Voir le catalogue') ?></a>
          <a class="btn btn-pc-wa btn-lg" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-2"></i><?= t('Devis sur WhatsApp') ?></a>
        </div>
        <div class="pc-stats" data-aos="fade-up" data-aos-delay="320">
          <div><strong data-count="<?= $totalProduits ?>"><?= $totalProduits ?></strong><span><?= t('produits au catalogue') ?></span></div>
          <div><strong data-count="<?= count($categories) ?>"><?= count($categories) ?></strong><span><?= t('catégories') ?></span></div>
          <div><strong><i class="bi bi-whatsapp"></i></strong><span><?= t('réponse sur WhatsApp') ?></span></div>
        </div>
      </div>
      <div class="col-lg-5" data-aos="zoom-in" data-aos-delay="200">
        <div class="pc-hero-visual">
          <img src="assets/img/logo.jpg" width="640" height="640" alt="<?= t('Logo PCUPGRADE PRO') ?>">
          <span class="pc-chip c1"><i class="bi bi-pc-display"></i> <?= t('Ordinateurs') ?></span>
          <span class="pc-chip c2"><i class="bi bi-laptop"></i> <?= t('Portables') ?></span>
          <span class="pc-chip c3"><i class="bi bi-layout-sidebar-inset"></i> <?= t('Mobilier') ?></span>
        </div>
      </div>
    </div>
  </div>
  <svg class="pc-wave" viewBox="0 0 1440 70" preserveAspectRatio="none" aria-hidden="true"><path d="M0 40C240 80 480 0 720 25S1200 75 1440 30V70H0Z"/></svg>
</section>

<!-- ===== Produits récents ===== -->
<?php if ($carouselProducts): ?>
  <?php $carouselTitle = 'Produits récents'; $carouselEyebrow = 'Nouveautés'; $carouselMoreUrl = 'produits.php'; require __DIR__ . '/includes/product-carousel.php'; ?>
<?php else: ?>
  <section class="pc-section">
    <div class="container">
      <span class="pc-eyebrow"><?= t('Nouveautés') ?></span>
      <h2 class="pc-title mb-4"><?= t('Produits récents') ?></h2>
      <div class="pc-empty"><?= t('Le catalogue sera bientôt mis à jour.') ?></div>
    </div>
  </section>
<?php endif; ?>

<!-- ===== Catégories ===== -->
<section class="pc-section pc-section-alt pc-cats">
  <div class="container">
    <div class="pc-head" data-aos="fade-up">
      <div>
        <span class="pc-eyebrow"><?= t('Notre catalogue') ?></span>
        <h2 class="pc-title"><?= t('Nos catégories') ?></h2>
      </div>
      <a class="pc-link" href="produits.php"><?= t('Tous les produits') ?> <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-3 g-lg-4 justify-content-center">
      <?php foreach ($categories as $i => $category): ?>
        <div class="col-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 70 ?>">
          <?php $total = (int)$category['total']; ?>
          <a class="pc-cat<?= $total ? '' : ' is-empty' ?>" href="produits.php?categorie=<?= (int)$category['id'] ?>">
            <span class="pc-ico"><i class="bi <?= e(cat_icon($category['nom'])) ?>"></i></span>
            <strong><?= e(__($category['nom'])) ?></strong>
            <small><?= $total ? $total . ' ' . t($total > 1 ? 'produits' : 'produit') : t('Bientôt disponible') ?></small>
            <?php if ($total): ?><span class="pc-cat-more"><?= t('Voir les produits') ?> <i class="bi bi-arrow-right"></i></span><?php endif; ?>
          </a>
        </div>
      <?php endforeach; ?>
      <?php if (!$categories): ?>
        <div class="col-12"><div class="pc-empty"><?= t('Les catégories seront bientôt disponibles.') ?></div></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ===== Atouts ===== -->
<section class="pc-section pc-atouts">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="pc-eyebrow"><?= t('Pourquoi nous choisir') ?></span>
      <h2 class="pc-title"><?= t('Les avantages PCUPGRADE PRO') ?></h2>
    </div>
    <div class="row g-4">
      <?php
      $atouts = [
        ['bi-patch-check',  'Reconditionnés d\'usine', 'Des produits de grandes marques remis à neuf en usine, à prix compétitif.'],
        ['bi-building',    'Mobilier de bureau',    'Tables et mobilier professionnels pour aménager vos espaces.'],
        ['bi-chat-dots',   'Devis sur WhatsApp',    'Un message suffit : le produit est déjà rempli dans la conversation.'],
        ['bi-headset',     'Conseils personnalisés','Une équipe qui vous oriente vers l\'équipement adapté à votre besoin.'],
      ];
      foreach ($atouts as $i => [$icon, $titre, $texte]): ?>
        <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
          <div class="pc-feature">
            <span class="pc-ico"><i class="bi <?= e($icon) ?>"></i></span>
            <h3><?= t($titre) ?></h3>
            <p><?= t($texte) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== À propos ===== -->
<section class="pc-section pt-0">
  <div class="container">
    <div class="pc-about" data-aos="fade-up">
      <div class="row g-4 align-items-center">
        <div class="col-lg-7">
          <span class="pc-eyebrow"><?= t('Qui sommes-nous') ?></span>
          <h2 class="pc-title mb-3"><?= t('Une filiale de PCUPGRADE Mada') ?></h2>
          <p class="mb-0"><?= t("PCUPGRADE PRO est une filiale de PCUPGRADE Mada. Elle se spécialise dans la vente de PC de grandes marques tels que DELL, HP et LENOVO. Dans le but d'offrir une large gamme de produits à prix compétitif, nous proposons des produits reconditionnés d'usine.") ?></p>
        </div>
        <div class="col-lg-5">
          <div class="pc-brands" aria-label="<?= t('Marques proposées') ?>">
            <?php foreach (['dell' => 'DELL', 'hp' => 'HP', 'lenovo' => 'LENOVO'] as $slug => $brand):
            $logo = null;
            foreach (['svg', 'png', 'webp', 'jpg'] as $ext) {
              if (is_file(__DIR__ . "/assets/img/brands/$slug.$ext")) { $logo = "assets/img/brands/$slug.$ext"; break; }
            } ?>
            <span><?php if ($logo): ?><img src="<?= e($logo) ?>" alt="" loading="lazy" height="34"><?php endif; ?><b><?= e($brand) ?></b></span>
          <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== Comment commander ===== -->
<section class="pc-section pc-section-alt">
  <div class="container">
    <div class="text-center mb-5" data-aos="fade-up">
      <span class="pc-eyebrow"><?= t('Simple et rapide') ?></span>
      <h2 class="pc-title"><?= t('Comment demander un devis') ?></h2>
    </div>
    <div class="row g-4">
      <?php
      $etapes = [
        ['1', 'bi-search',     'Choisissez',  'Parcourez le catalogue et ouvrez la fiche du produit qui vous intéresse.'],
        ['2', 'bi-whatsapp',   'Écrivez-nous','Le bouton WhatsApp ouvre la conversation avec le nom du produit déjà indiqué.'],
        ['3', 'bi-receipt',    'Recevez votre devis','Notre équipe confirme le prix et la disponibilité, puis vous guide.'],
      ];
      foreach ($etapes as $i => [$n, $icon, $titre, $texte]): ?>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
          <div class="pc-step">
            <span class="pc-step-n"><?= e($n) ?></span>
            <i class="bi <?= e($icon) ?>"></i>
            <h3><?= t($titre) ?></h3>
            <p><?= t($texte) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== Appel à l'action ===== -->
<section class="pc-section">
  <div class="container">
    <div class="pc-cta" data-aos="zoom-in-up">
      <div>
        <span class="pc-eyebrow text-white-50"><?= t('Un besoin particulier ?') ?></span>
        <h2><?= t('Parlons de votre projet.') ?></h2>
        <p><?= t("Dites-nous ce que vous cherchez : nous vous orientons vers l'équipement adapté.") ?></p>
      </div>
      <div class="d-flex flex-wrap gap-3">
        <a class="btn btn-pc-light btn-lg" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-2"></i>WhatsApp</a>
        <a class="btn btn-outline-light btn-lg" href="contact.php"><i class="bi bi-envelope me-2"></i><?= t('Nous écrire') ?></a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
