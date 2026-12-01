<?php
require_once __DIR__ . '/config/config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = db()->prepare("SELECT p.*, c.nom AS categorie FROM produits p LEFT JOIN categories c ON c.id=p.categorie_id WHERE p.id=? AND p.visible=1");
$stmt->execute([$id ?: 0]); $product = $stmt->fetch();
if (!$product) { http_response_code(404); $pageTitle='Produit introuvable'; require __DIR__.'/includes/header.php'; echo '<div class="container py-5"><h1>Produit introuvable</h1><a href="produits.php">Retour au catalogue</a></div>'; require __DIR__.'/includes/footer.php'; exit; }
$pageTitle = $product['nom']; require __DIR__ . '/includes/header.php';
?>
<section class="container py-5">
 <div class="row g-5 align-items-start">
  <div class="col-lg-6"><div class="detail-image"><?php if ($product['image']): ?><img src="uploads/produits/<?= e($product['image']) ?>" alt="<?= e($product['nom']) ?>"><?php else: ?><div class="image-placeholder">PCUPGRADE PRO</div><?php endif; ?></div></div>
  <div class="col-lg-6"><div class="small text-danger fw-semibold"><?= e($product['categorie'] ?? 'Produit') ?></div><h1 class="fw-bold mt-2"><?= e($product['nom']) ?></h1>
   <div class="detail-price my-3"><?= $product['prix'] !== null ? number_format((float)$product['prix'], 0, ',', ' ') . ' Ar' : 'Nous contacter pour le prix' ?></div>
   <p class="text-secondary"><?= nl2br(e($product['description'])) ?></p>
   <a class="btn btn-red btn-lg mt-3" href="<?= e(whatsapp_link($product['nom'])) ?>" target="_blank" rel="noopener">Demander sur WhatsApp</a>
   <p class="small text-secondary mt-3">Le prix et la disponibilité sont à confirmer auprès de notre équipe.</p>
  </div>
 </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
