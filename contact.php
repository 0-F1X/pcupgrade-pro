<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/site.php';

$pageTitle       = 'Contact';
$metaDescription = 'Contactez PCUPGRADE PRO sur WhatsApp, par téléphone ou par e-mail pour un devis ou un conseil sur votre équipement.';
$activeNav       = 'contact';

require __DIR__ . '/includes/header.php';
?>

<section class="pc-page-head">
  <div class="container">
    <nav aria-label="Fil d'Ariane"><ol class="pc-crumb"><li><a href="index.php">Accueil</a></li><li aria-current="page">Contact</li></ol></nav>
    <h1 data-aos="fade-up">Parlons de vos besoins.</h1>
    <p data-aos="fade-up" data-aos-delay="80">Une question sur un produit ou un équipement professionnel ? Écrivez-nous, nous vous répondons avec un devis.</p>
  </div>
</section>

<section class="pc-section pt-4">
  <div class="container">
    <div class="row g-4 mb-5">
      <div class="col-md-6 col-lg-3" data-aos="fade-up">
        <a class="pc-contact-card wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">
          <span class="pc-ico"><i class="bi bi-whatsapp"></i></span>
          <strong>WhatsApp</strong><span><?= e(SITE_PHONE_LABEL) ?></span><small>Réponse la plus rapide</small>
        </a>
      </div>
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="70">
        <a class="pc-contact-card" href="tel:+<?= e(SITE_WA) ?>">
          <span class="pc-ico"><i class="bi bi-telephone"></i></span>
          <strong>Téléphone</strong><span><?= e(SITE_PHONE_LABEL) ?></span><small>Appelez-nous</small>
        </a>
      </div>
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="140">
        <a class="pc-contact-card" href="mailto:<?= e(SITE_MAIL) ?>">
          <span class="pc-ico"><i class="bi bi-envelope"></i></span>
          <strong>E-mail</strong><span class="text-break"><?= e(SITE_MAIL) ?></span><small>Pour les demandes détaillées</small>
        </a>
      </div>
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="210">
        <a class="pc-contact-card" href="<?= e(map_link()) ?>" target="_blank" rel="noopener">
          <span class="pc-ico"><i class="bi bi-geo-alt"></i></span>
          <strong>Notre local</strong><span><?= e(site_address()) ?></span>
          <small><?php if (site_hours() !== ''): ?><i class="bi bi-clock"></i> <?= e(site_hours()) ?> · <?php endif; ?>Voir sur la carte</small>
        </a>
      </div>
    </div>

    <div class="row g-5">
      <div class="col-lg-7" data-aos="fade-right">
        <div class="pc-form-card">
          <h2 class="h4 fw-bold mb-1">Envoyez-nous votre demande</h2>
          <p class="text-secondary mb-4">Votre message s'ouvre dans WhatsApp ou dans votre messagerie, prêt à être envoyé.</p>
          <form id="contact-form" novalidate>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label" for="c-nom">Votre nom</label>
                <input class="form-control" id="c-nom" name="nom" maxlength="80" required autocomplete="name">
                <div class="invalid-feedback">Indiquez votre nom.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="c-sujet">Sujet</label>
                <select class="form-select" id="c-sujet" name="sujet">
                  <option>Demande de devis</option>
                  <option value="Demande de proforma">Demande de facture proforma</option>
                  <option>Renseignement sur un produit</option>
                  <option>Équipement pour une entreprise</option>
                  <option>Autre demande</option>
                </select>
              </div>
              <div class="col-12" id="proforma-box" hidden>
                <div class="pc-proforma">
                  <div class="pc-proforma-head"><i class="bi bi-file-earmark-text"></i><div><strong>Facture proforma</strong><small>Indiquez au nom de qui elle doit être établie.</small></div></div>
                  <div class="row g-3">
                    <div class="col-12">
                      <label class="form-label" for="c-pf-nom">Au nom de <span class="text-danger">*</span></label>
                      <input class="form-control" id="c-pf-nom" maxlength="120" placeholder="Nom de la personne ou raison sociale de l'entreprise" autocomplete="organization">
                      <div class="invalid-feedback">Indiquez le nom pour la proforma.</div>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="c-pf-nif">NIF <small class="text-secondary fw-normal">(si possible)</small></label>
                      <input class="form-control" id="c-pf-nif" maxlength="40" inputmode="numeric" placeholder="Numéro d'identification fiscale">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label" for="c-pf-stat">STAT <small class="text-secondary fw-normal">(si possible)</small></label>
                      <input class="form-control" id="c-pf-stat" maxlength="40" inputmode="numeric" placeholder="Numéro statistique">
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12">
                <label class="form-label" for="c-message">Votre message</label>
                <textarea class="form-control" id="c-message" name="message" rows="5" maxlength="1000" required minlength="10" placeholder="Décrivez votre besoin : produit, quantité, délai…"></textarea>
                <div class="invalid-feedback">Écrivez au moins 10 caractères.</div>
                <div class="pc-counter"><span id="c-count">0</span>/1000</div>
              </div>
            </div>
            <div class="d-grid gap-2 d-sm-flex mt-4">
              <button type="button" class="btn btn-pc-wa px-4 py-2" data-send="wa"><i class="bi bi-whatsapp me-2"></i>Envoyer sur WhatsApp</button>
              <button type="button" class="btn btn-pc-ghost px-4 py-2" data-send="mail"><i class="bi bi-envelope me-2"></i>Envoyer par e-mail</button>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-5" data-aos="fade-left">
        <h2 class="h4 fw-bold mb-3">Questions fréquentes</h2>
        <div class="accordion pc-accordion" id="faq">
          <div class="accordion-item">
            <h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#f1" aria-expanded="true" aria-controls="f1">Comment demander un devis ?</button></h3>
            <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faq"><div class="accordion-body">Ouvrez la fiche du produit et cliquez sur « Demander un devis » : WhatsApp s'ouvre avec le nom du produit déjà indiqué.</div></div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2" aria-expanded="false" aria-controls="f2">Pourquoi certains prix ne sont pas affichés ?</button></h3>
            <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body">Quand le prix dépend de la configuration ou de la quantité, il est indiqué « Nous contacter ». Écrivez-nous pour le connaître.</div></div>
          </div>
          <div class="accordion-item">
            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f3" aria-expanded="false" aria-controls="f3">Le prix et la disponibilité sont-ils confirmés ?</button></h3>
            <div id="f3" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body">Oui, notre équipe confirme le prix et la disponibilité avant toute commande.</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="pc-section pc-section-alt" aria-labelledby="map-title">
  <div class="container">
    <div class="pc-head">
      <div><span class="pc-eyebrow">Venez nous voir</span><h2 class="pc-title" id="map-title">Notre local</h2></div>
      <a class="pc-link" href="<?= e(map_link()) ?>" target="_blank" rel="noopener">Ouvrir dans Google Maps <i class="bi bi-arrow-right"></i></a>
    </div>
    <p class="text-secondary mb-3"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= e(site_address()) ?></p>
    <div class="pc-map">
      <iframe title="Carte : local PCUPGRADE PRO" src="<?= e(map_embed()) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
