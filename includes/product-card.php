<div class="product-card h-100">
  <a href="produit.php?id=<?= (int)$product['id'] ?>" class="product-image">
    <?php if (!empty($product['image'])): ?><img src="uploads/produits/<?= e($product['image']) ?>" alt="<?= e($product['nom']) ?>">
    <?php else: ?><div class="image-placeholder">PCUPGRADE PRO</div><?php endif; ?>
  </a>
  <div class="p-3">
    <div class="small text-secondary"><?= e($product['categorie'] ?? 'Produit') ?></div>
    <h3 class="h6 fw-semibold mt-1"><a class="text-dark text-decoration-none" href="produit.php?id=<?= (int)$product['id'] ?>"><?= e($product['nom']) ?></a></h3>
    <div class="price mb-3"><?= $product['prix'] !== null ? number_format((float)$product['prix'], 0, ',', ' ') . ' Ar' : 'Nous contacter' ?></div>
    <a class="btn btn-outline-danger w-100" href="<?= e(whatsapp_link($product['nom'])) ?>" target="_blank" rel="noopener">Demander sur WhatsApp</a>
  </div>
</div>
