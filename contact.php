<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/site.php';

$pageTitle       = __('Contact');
$metaDescription = __('Contactez PCUPGRADE PRO sur WhatsApp, par téléphone ou par e-mail pour un devis ou un conseil sur votre équipement.');
$activeNav       = 'contact';

require __DIR__ . '/includes/header.php';
?>

<section class="pc-page-head">
  <div class="container">
    <nav aria-label="<?= t("Fil d'Ariane") ?>"><ol class="pc-crumb"><li><a href="index.php"><?= t('Accueil') ?></a></li><li aria-current="page"><?= t('Contact') ?></li></ol></nav>
    <h1 data-aos="fade-up"><?= t('Parlons de vos besoins.') ?></h1>
    <p data-aos="fade-up" data-aos-delay="80"><?= t('Une question sur un produit ou un équipement professionnel ? Écrivez-nous, nous vous répondons avec un devis.') ?></p>
  </div>
</section>

<section class="pc-section pt-4">
  <div class="container">
    <div class="row g-4 mb-5">
      <div class="col-md-6 col-lg-3" data-aos="fade-up">
        <a class="pc-contact-card wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">
          <span class="pc-ico"><i class="bi bi-whatsapp"></i></span>
          <strong>WhatsApp</strong><span><?= e(SITE_PHONE_LABEL) ?></span><small><?= t('Réponse la plus rapide') ?></small>
        </a>
      </div>
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="70">
        <a class="pc-contact-card" href="tel:+<?= e(SITE_WA) ?>">
          <span class="pc-ico"><i class="bi bi-telephone"></i></span>
          <strong><?= t('Téléphone') ?></strong><span><?= e(SITE_PHONE_LABEL) ?></span><small><?= t('Appelez-nous') ?></small>
        </a>
      </div>
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="140">
        <a class="pc-contact-card" href="mailto:<?= e(SITE_MAIL) ?>">
          <span class="pc-ico"><i class="bi bi-envelope"></i></span>
          <strong><?= t('E-mail') ?></strong><span class="text-break"><?= e(SITE_MAIL) ?></span><small><?= t('Pour les demandes détaillées') ?></small>
        </a>
      </div>
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="210">
        <a class="pc-contact-card" href="<?= e(map_link()) ?>" target="_blank" rel="noopener">
          <span class="pc-ico"><i class="bi bi-geo-alt"></i></span>
          <strong><?= t('Notre local') ?></strong><span><?= e(site_address()) ?></span>
          <small><?php if (site_hours() !== ''): ?><i class="bi bi-clock"></i> <?= e(site_hours()) ?> · <?php endif; ?><?= t('Voir sur la carte') ?></small>
        </a>
      </div>
    </div>

    <div class="row g-5">
      <div class="col-lg-7" data-aos="fade-right">
        <div class="pc-form-card">
          <h2 class="h4 fw-bold mb-1"><?= t('Envoyez-nous votre demande') ?></h2>
          <p class="text-secondary mb-4"><?= t("Votre message s'ouvre dans WhatsApp ou dans votre messagerie, prêt à être envoyé.") ?></p>
          <form id="contact-form" novalidate>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label" for="c-nom"><?= t('Votre nom') ?></label>
                <input class="form-control" id="c-nom" name="nom" maxlength="80" required autocomplete="name">
                <div class="invalid-feedback"><?= t('Indiquez votre nom.') ?></div>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="c-sujet"><?= t('Sujet') ?></label>
                <select class="form-select" id="c-sujet" name="sujet">
                  <option value="Demande de devis"><?= t('Demande de devis') ?></option>
                  <option value="Demande de proforma"><?= t('Demande de facture proforma') ?></option>
                  <option value="Renseignement sur un produit"><?= t('Renseignement sur un produit') ?></option>
                  <option value="Équipement pour une entreprise"><?= t('Équipement pour une entreprise') ?></option>
                  <option value="Autre demande"><?= t('Autre demande') ?></option>
                </select>
              </div>
              <div class="col-12" id="proforma-box" hidden>
                <div class="pc-proforma">
                  <div class="pc-proforma-head"><i class="bi bi-file-earmark-text"></i><div><strong><?= t('Facture proforma') ?></strong><small><?= t('Indiquez au nom de qui elle doit être établie.') ?></small></div></div>
                  <div class="row g-3">
                    <div class="col-12">
                      <label class="form-label" for="c-pf-nom"><?= t('Au nom de') ?> <span class="text-danger">*</span></label>
                      <input class="form-control" id="c-pf-nom" maxlength="120" placeholder="<?= t("Nom de la personne ou raison sociale de l'entreprise") ?>" autocomplete="organization">
                      <div class="invalid-feedback"><?= t('Indiquez le nom pour la proforma.') ?></div>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="c-pf-nif">NIF <small class="text-secondary fw-normal"><?= t('(si possible)') ?></small></label>
                      <input class="form-control" id="c-pf-nif" maxlength="40" inputmode="numeric" placeholder="<?= t("Numéro d'identification fiscale") ?>">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="c-pf-stat">STAT <small class="text-secondary fw-normal"><?= t('(si possible)') ?></small></label>
                      <input class="form-control" id="c-pf-stat" maxlength="40" inputmode="numeric" placeholder="<?= t('Numéro statistique') ?>">
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12">
                <label class="form-label" for="c-message"><?= t('Votre message') ?></label>
                <textarea class="form-control" id="c-message" name="message" rows="5" maxlength="1000" required minlength="10" placeholder="<?= t('Décrivez votre besoin : produit, quantité, délai…') ?>"></textarea>
                <div class="invalid-feedback"><?= t('Écrivez au moins 10 caractères.') ?></div>
                <div class="pc-counter"><span id="c-count">0</span>/1000</div>
              </div>
            </div>
            <div class="d-grid gap-2 d-sm-flex mt-4">
              <button type="button" class="btn btn-pc-wa px-4 py-2" data-send="wa"><i class="bi bi-whatsapp me-2"></i><?= t('Envoyer sur WhatsApp') ?></button>
              <button type="button" class="btn btn-pc-ghost px-4 py-2" data-send="mail"><i class="bi bi-envelope me-2"></i><?= t('Envoyer par e-mail') ?></button>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-5" data-aos="fade-left">
        <h2 class="h4 fw-bold mb-3"><?= t('Questions fréquentes') ?></h2>
        <div class="accordion pc-accordion" id="faq">
          <div class="accordion-item">
            <h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#f1" aria-expanded="true" aria-controls="f1"><?= t('Comment demander un devis ?') ?></button></h3>
            <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faq"><div class="accordion-body"><?= t("Ouvrez la fiche du produit et cliquez sur « Demander un devis » : WhatsApp s'ouvre avec le nom du produit déjà indiqué.") ?></div></div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2" aria-expanded="false" aria-controls="f2"><?= t('Pourquoi certains prix ne sont pas affichés ?') ?></button></h3>
            <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body"><?= t('Quand le prix dépend de la configuration ou de la quantité, il est indiqué « Nous contacter ». Écrivez-nous pour le connaître.') ?></div></div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f3" aria-expanded="false" aria-controls="f3"><?= t('Le prix et la disponibilité sont-ils confirmés ?') ?></button></h3>
            <div id="f3" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body"><?= t('Oui, notre équipe confirme le prix et la disponibilité avant toute commande.') ?></div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="pc-section pc-section-alt" aria-labelledby="map-title">
  <div class="container">
    <div class="pc-head">
      <div><span class="pc-eyebrow"><?= t('Venez nous voir') ?></span><h2 class="pc-title" id="map-title"><?= t('Notre local') ?></h2></div>
      <a class="pc-link" href="<?= e(map_link()) ?>" target="_blank" rel="noopener"><?= t('Ouvrir dans Google Maps') ?> <i class="bi bi-arrow-right"></i></a>
    </div>
    <p class="text-secondary mb-3"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= e(site_address()) ?></p>
    <div class="pc-map">
      <iframe title="<?= t('Carte : local PCUPGRADE PRO') ?>" src="<?= e(map_embed()) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
