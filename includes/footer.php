</main>

<footer class="pc-footer">
  <div class="container py-5">
    <div class="row g-5">
      <div class="col-lg-5">
        <a class="pc-brand mb-3" href="index.php"><img src="assets/img/logo-sm.jpg" width="52" height="52" alt=""><span class="wm"><b>PC</b> UPGRADE<i></i><em>pro</em></span></a>
        <p class="mb-4"><?= t("Filiale de PCUPGRADE Mada, spécialisée dans les PC de grandes marques (DELL, HP, LENOVO) reconditionnés d'usine, à prix compétitif.") ?></p>
        <a class="btn btn-pc-wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-2"></i><?= t('Discuter sur WhatsApp') ?></a>
      </div>
      <div class="col-6 col-lg-3">
        <h2 class="h6"><?= t('Navigation') ?></h2>
        <ul class="list-unstyled m-0">
          <li><a href="index.php"><?= t('Accueil') ?></a></li>
          <li><a href="produits.php"><?= t('Nos produits') ?></a></li>
          <li><a href="contact.php"><?= t('Contact') ?></a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-4">
        <h2 class="h6"><?= t('Nous joindre') ?></h2>
        <ul class="list-unstyled m-0">
          <li><a href="tel:+<?= e(SITE_WA) ?>"><i class="bi bi-telephone"></i><?= e(SITE_PHONE_LABEL) ?></a></li>
          <li><a href="mailto:<?= e(SITE_MAIL) ?>"><i class="bi bi-envelope"></i><?= e(SITE_MAIL) ?></a></li>
          <?php if (site_address() !== ''): ?><li><a href="<?= e(map_link()) ?>" target="_blank" rel="noopener"><i class="bi bi-geo-alt"></i><?= e(site_address()) ?></a></li><?php endif; ?>
          <?php if (site_hours() !== ''): ?><li class="addr"><i class="bi bi-clock"></i><?= e(site_hours()) ?></li><?php endif; ?>
        </ul>
      </div>
    </div>
    <hr>
    <div class="d-flex flex-wrap justify-content-between gap-2 small">
      <span><?= t('© %s %s. Tous droits réservés.', date('Y'), SITE_NAME) ?></span>
      <span>Madagascar</span>
    </div>
  </div>
</footer>

<button type="button" class="pc-top" aria-label="<?= t('Retour en haut') ?>" title="<?= t('Retour en haut') ?>" hidden><i class="bi bi-chevron-up" aria-hidden="true"></i></button>

<a class="pc-wa-float" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" aria-label="<?= t('Écrire sur WhatsApp') ?>"><i class="bi bi-whatsapp"></i></a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/js/glightbox.min.js" defer></script>
<script src="<?= e(asset_v('assets/js/site.js')) ?>" defer></script>
</body>
</html>
