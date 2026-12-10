/* PCUPGRADE PRO : comportements du site public.
   Chaque bibliothèque (AOS, Swiper, GLightbox) est facultative : si elle ne charge pas, le site reste utilisable. */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  function init() {
    // Ombre de la barre de navigation au défilement
    var nav = $('.pc-nav');
    if (nav) {
      var onScroll = function () { nav.classList.toggle('scrolled', window.scrollY > 8); };
      onScroll();
      window.addEventListener('scroll', onScroll, { passive: true });
    }

    // Animations à l'apparition (AOS). Sans AOS, on retire les attributs pour que tout reste visible.
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (window.AOS && !reduce) {
      window.AOS.init({ duration: 700, easing: 'ease-out-cubic', once: true, offset: 60 });
    } else {
      $$('[data-aos]').forEach(function (el) { el.removeAttribute('data-aos'); });
    }

    // Carrousels de produits (Swiper)
    if (window.Swiper) {
      $$('.pc-swiper').forEach(function (el) {
        var section = el.closest('section');
        new window.Swiper(el, {
          slidesPerView: 1.25, spaceBetween: 16, grabCursor: true, watchOverflow: true,
          navigation: { prevEl: $('.pc-prev', section), nextEl: $('.pc-next', section), disabledClass: 'swiper-button-disabled' },
          breakpoints: { 576: { slidesPerView: 2.2, spaceBetween: 18 }, 768: { slidesPerView: 3, spaceBetween: 20 }, 1200: { slidesPerView: 4, spaceBetween: 22 } }
        });
      });
    } else {
      // Sans Swiper : les boutons font défiler la liste
      $$('.pc-swiper').forEach(function (el) {
        var section = el.closest('section');
        var wrap = $('.swiper-wrapper', el);
        var prev = $('.pc-prev', section), next = $('.pc-next', section);
        if (prev) prev.addEventListener('click', function () { wrap.scrollBy({ left: -280, behavior: 'smooth' }); });
        if (next) next.addEventListener('click', function () { wrap.scrollBy({ left: 280, behavior: 'smooth' }); });
      });
    }

    // Agrandissement des photos (GLightbox)
    if (window.GLightbox) { window.GLightbox({ selector: '.glightbox', touchNavigation: true, loop: false }); }

    // Compteurs animés de l'accueil
    var counters = $$('[data-count]');
    if (counters.length && 'IntersectionObserver' in window && !reduce) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (!en.isIntersecting) return;
          io.unobserve(en.target);
          var el = en.target, end = parseInt(el.getAttribute('data-count'), 10) || 0, t0 = null;
          if (end < 1) return;
          (function step(ts) {
            t0 = t0 || ts;
            var p = Math.min((ts - t0) / 900, 1);
            el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(step);
          })(performance.now());
        });
      }, { threshold: .4 });
      counters.forEach(function (c) { io.observe(c); });
    }

    // Tri du catalogue : envoi automatique
    $$('select[data-autosubmit]').forEach(function (s) { s.addEventListener('change', function () { s.form.submit(); }); });

    // Bouton « Partager » de la fiche produit
    $$('[data-share]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var data = { title: btn.getAttribute('data-title') || document.title, url: window.location.href };
        var label = $('span', btn);
        if (navigator.share) { navigator.share(data).catch(function () {}); return; }
        if (navigator.clipboard) {
          navigator.clipboard.writeText(data.url).then(function () {
            if (label) { var old = label.textContent; label.textContent = 'Lien copié'; setTimeout(function () { label.textContent = old; }, 1800); }
          });
        }
      });
    });

    // Formulaire de contact : validation puis ouverture de WhatsApp ou de la messagerie
    var form = $('#contact-form');
    if (form) {
      var nom = $('#c-nom'), msg = $('#c-message'), sujet = $('#c-sujet'), count = $('#c-count');
      var WA = document.body.getAttribute('data-wa') || '', MAIL = document.body.getAttribute('data-mail') || '';
      msg.addEventListener('input', function () { count.textContent = msg.value.length; });
      var box = $('#proforma-box'), pfNom = $('#c-pf-nom'), pfNif = $('#c-pf-nif'), pfStat = $('#c-pf-stat');
      var isPro = function () { return sujet.value === 'Demande de proforma'; };
      var togglePro = function () {
        if (!box) return;
        box.hidden = !isPro();
        if (isPro()) { msg.placeholder = 'Produits souhaités, quantités, délai…'; }
      };
      sujet.addEventListener('change', togglePro);
      togglePro();
      if (pfNom) pfNom.addEventListener('input', function () { pfNom.classList.remove('is-invalid'); });
      var valide = function () {
        var ok = true;
        if (isPro() && pfNom) {
          var badPf = !pfNom.value.trim();
          pfNom.classList.toggle('is-invalid', badPf);
          if (badPf) ok = false;
        }
        [nom, msg].forEach(function (f) {
          var bad = !f.value.trim() || (f === msg && f.value.trim().length < 10);
          f.classList.toggle('is-invalid', bad);
          if (bad) ok = false;
        });
        return ok;
      };
      var texte = function () {
        var t = 'Bonjour PCUPGRADE PRO, je suis ' + nom.value.trim() + '.\nSujet : ' + sujet.value;
        if (isPro()) {
          t += '\n\nProforma à établir au nom de : ' + pfNom.value.trim();
          t += '\nNIF : ' + (pfNif.value.trim() || 'non communiqué');
          t += '\nSTAT : ' + (pfStat.value.trim() || 'non communiqué');
        }
        return t + '\n\n' + msg.value.trim();
      };
      $$('[data-send]', form).forEach(function (btn) {
        btn.addEventListener('click', function () {
          if (!valide()) { var bad = $('.is-invalid', form); if (bad) bad.focus(); return; }
          if (btn.getAttribute('data-send') === 'wa') {
            window.open('https://wa.me/' + WA + '?text=' + encodeURIComponent(texte()), '_blank', 'noopener');
          } else {
            window.location.href = 'mailto:' + MAIL + '?subject=' + encodeURIComponent(sujet.value) + '&body=' + encodeURIComponent(texte());
          }
        });
      });
      [nom, msg].forEach(function (f) { f.addEventListener('input', function () { f.classList.remove('is-invalid'); }); });
    }
  }

  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }
})();
