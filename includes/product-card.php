<?php /* Carte produit : attend la variable $product */ ?>
<article class="pc-card h-100">
  <a href="produit.php?id=<?= (int)$product['id'] ?>" class="pc-card-img" tabindex="-1" aria-hidden="true">
    <?php if (!empty($product['image'])): ?>
      <img src="<?= e(img_url($product['image'])) ?>" alt="" loading="lazy">
    <?php else: ?>
      <span class="pc-ph"><i class="bi bi-box-seam"></i></span>
    <?php endif; ?>
    <span class="pc-badge"><?= e(__($product['categorie'] ?? 'Produit')) ?></span>
  </a>
  <div class="pc-card-body">
    <h3 class="pc-card-title"><a href="produit.php?id=<?= (int)$product['id'] ?>"><?= e($product['nom']) ?></a></h3>
    <div class="pc-price<?= ($product['prix'] === null || $product['prix'] === '') ? ' on-request' : '' ?>"><?= e(price_text($product['prix'])) ?></div>
    <div class="pc-card-actions">
      <a class="btn btn-pc-wa btn-sm flex-grow-1" data-product="<?= (int)$product['id'] ?>" href="<?= e(wa_link($product['nom'])) ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-1"></i><?= t('Devis') ?></a>
      <a class="btn btn-pc-ghost btn-sm" href="produit.php?id=<?= (int)$product['id'] ?>" aria-label="<?= t('Voir %s', $product['nom']) ?>"><i class="bi bi-arrow-right"></i></a>
    </div>
  </div>
</article>
