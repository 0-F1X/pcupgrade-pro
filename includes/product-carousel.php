<?php /* Carrousel Swiper : attend $carouselProducts, optionnellement $carouselTitle / $carouselEyebrow */ ?>
<?php if (!empty($carouselProducts)): ?>
<section class="pc-section">
  <div class="container">
    <div class="pc-head" data-aos="fade-up">
      <div>
        <span class="pc-eyebrow"><?= e(__($carouselEyebrow ?? 'Découvrez')) ?></span>
        <h2 class="pc-title"><?= e(__($carouselTitle ?? 'Nos produits')) ?></h2>
      </div>
      <div class="d-flex gap-2">
        <button type="button" class="pc-arrow pc-prev" aria-label="<?= t('Produits précédents') ?>"><i class="bi bi-arrow-left"></i></button>
        <button type="button" class="pc-arrow pc-next" aria-label="<?= t('Produits suivants') ?>"><i class="bi bi-arrow-right"></i></button>
      </div>
    </div>
    <div class="swiper pc-swiper" data-aos="fade-up" data-aos-delay="100">
      <div class="swiper-wrapper">
        <?php foreach ($carouselProducts as $product): ?>
          <div class="swiper-slide"><?php require __DIR__ . '/product-card.php'; ?></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>
