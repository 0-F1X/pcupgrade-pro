<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Contact';
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading"><div class="container py-5"><span class="eyebrow">CONTACT</span><h1 class="fw-bold mt-2">Parlons de vos besoins.</h1><p class="text-secondary">Une question sur un produit ou un équipement professionnel ? Contactez-nous.</p><a class="btn btn-red btn-lg mt-2" href="<?= e(whatsapp_link()) ?>" target="_blank" rel="noopener">Écrire sur WhatsApp</a></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
