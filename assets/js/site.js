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
            if (label) { var old = label.textContent; label.textContent = (window.PC_T && PC_T.copied) || 'Lien copié'; setTimeout(function () { label.textContent = old; }, 1800); }
          });
        }
      });
    });

    // Suivi des demandes (alimente la page Statistiques de l'admin) : un clic = une demande lancée
    var track = function (canal, type, produit, source) {
      try {
        var d = new FormData();
        d.append('canal', canal); d.append('type', type); d.append('source', source);
        d.append('page', (location.pathname.split('/').pop() || 'index.php'));
        if (produit) d.append('produit', produit);
        if (navigator.sendBeacon) { navigator.sendBeacon('track.php', d); }
        else if (window.fetch) { fetch('track.php', { method: 'POST', body: d, keepalive: true }); }
      } catch (e) { /* le suivi ne doit jamais gêner le visiteur */ }
    };
    document.addEventListener('click', function (ev) {
      var a = ev.target.closest ? ev.target.closest('a[href]') : null;
      if (!a) return;
      if (a.hasAttribute('data-order') && window.bootstrap) return; // ajout au panier : compté à l'envoi de la commande
      var h = a.getAttribute('href') || '';
      var canal = h.indexOf('https://wa.me/') === 0 ? 'whatsapp' : (h.indexOf('mailto:') === 0 ? 'mail' : '');
      if (!canal) return;
      var pid = a.getAttribute('data-product') || '';
      var type = pid ? 'devis' : 'contact';
      try { if (/proforma/i.test(decodeURIComponent(h))) type = 'proforma'; } catch (e) {}
      track(canal, type, pid, a.classList.contains('pc-wa-float') ? 'flottant' : 'bouton');
    });

    // Panier (mémorisé dans le navigateur) puis une seule commande sur WhatsApp
    var orderModal = $('#order-modal'), orderForm = $('#order-form');
    if (orderModal && orderForm && window.bootstrap) {
      var oNom = $('#o-nom'), oLieu = $('#o-lieu'), list = $('#o-list'), added = $('#pc-added');
      var fee = (window.PC_T && typeof PC_T.fee === 'number') ? PC_T.fee : 5000, KEY = 'pc_cart', memory = [], timer = null;
      var ar = function (n) { return String(n).replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + ' Ar'; };
      var clamp = function (n) { return Math.min(99, Math.max(1, parseInt(n, 10) || 1)); };
      var load = function () {
        try {
          var v = JSON.parse(window.localStorage.getItem(KEY) || '[]');
          memory = Array.isArray(v) ? v.filter(function (i) { return i && i.id && i.name; }) : [];
        } catch (e) { /* stockage bloqué : panier gardé pour la page en cours */ }
        return memory;
      };
      var save = function (items) {
        memory = items;
        try { window.localStorage.setItem(KEY, JSON.stringify(items)); } catch (e) { /* idem */ }
        render();
      };
      var amounts = function (items) {
        var sum = 0, unknown = false, T = window.PC_T || {}, ask = T.toConfirm || 'Prix à confirmer';
        items.forEach(function (i) { if (i.price === null) unknown = true; else sum += i.price * i.qty; });
        var plus = function (n) { return unknown ? ar(n) + ' + ' + ask : ar(n); };
        return { sub: sum ? plus(sum) : ask, total: sum ? plus(sum + fee) : ask + ' + ' + ar(fee) };
      };
      var node = function (tag, cls, text) {
        var el = document.createElement(tag);
        if (cls) el.className = cls;
        if (text !== undefined) el.textContent = text;
        return el;
      };
      var button = function (action, id, label, icon, cls) {
        var b = node('button', cls);
        b.type = 'button'; b.setAttribute('data-act', action); b.setAttribute('data-id', id); b.setAttribute('aria-label', label);
        b.appendChild(node('i', 'bi ' + icon));
        return b;
      };
      var render = function () {
        var items = memory, T = window.PC_T || {};
        var count = items.reduce(function (n, i) { return n + i.qty; }, 0);
        $$('.pc-cart-count').forEach(function (c) { c.textContent = count; c.hidden = !count; });
        $('#o-empty').hidden = !!items.length;
        $('#o-full').hidden = $('#o-foot').hidden = !items.length;
        list.textContent = '';
        items.forEach(function (i) {
          var li = node('li'), info = node('div', 'info'), q = node('div', 'qty');
          info.appendChild(node('strong', '', i.name));
          info.appendChild(node('small', '', i.price === null ? (T.toConfirm || 'Prix à confirmer') : ar(i.price * i.qty)));
          q.appendChild(button('minus', i.id, T.less || 'Diminuer', 'bi-dash'));
          q.appendChild(node('span', '', i.qty));
          q.appendChild(button('plus', i.id, T.more || 'Augmenter', 'bi-plus'));
          li.appendChild(info); li.appendChild(q);
          li.appendChild(button('remove', i.id, T.remove || 'Retirer', 'bi-x-lg', 'remove'));
          list.appendChild(li);
        });
        if (items.length) { var a = amounts(items); $('#o-sub').textContent = a.sub; $('#o-total').textContent = a.total; }
      };
      var modal = function () { return window.bootstrap.Modal.getOrCreateInstance(orderModal); };

      document.addEventListener('click', function (ev) {
        if (!ev.target.closest) return;
        var a = ev.target.closest('a[data-order]');
        if (a) {
          ev.preventDefault();
          var id = a.getAttribute('data-product'), p = a.getAttribute('data-price'), items = load().slice();
          var line = items.filter(function (i) { return i.id === id; })[0];
          if (!line) { line = { id: id, qty: 0 }; items.push(line); }
          line.name = a.getAttribute('data-name');
          line.price = p === '' ? null : parseInt(p, 10);
          line.qty = clamp(line.qty + 1);
          save(items);
          added.hidden = false;
          clearTimeout(timer);
          timer = setTimeout(function () { added.hidden = true; }, 4000);
          return;
        }
        if (ev.target.closest('[data-cart-open]')) { added.hidden = true; load(); render(); modal().show(); }
      });
      list.addEventListener('click', function (ev) {
        var b = ev.target.closest('button[data-act]');
        if (!b) return;
        var act = b.getAttribute('data-act'), id = b.getAttribute('data-id'), items = memory.slice();
        items.forEach(function (i) { if (i.id === id && act !== 'remove') i.qty = clamp(i.qty + (act === 'plus' ? 1 : -1)); });
        if (act === 'remove') items = items.filter(function (i) { return i.id !== id; });
        save(items);
        var again = $('button[data-act="' + act + '"][data-id="' + id + '"]', list);
        if (again) again.focus();
      });
      $('#o-clear').addEventListener('click', function () { save([]); });
      window.addEventListener('storage', function (ev) { if (ev.key === KEY) { load(); render(); } });
      [oNom, oLieu].forEach(function (f) { f.addEventListener('input', function () { f.classList.remove('is-invalid'); }); });
      orderForm.addEventListener('submit', function (ev) {
        ev.preventDefault();
        if (!memory.length) return;
        var bad = [oNom, oLieu].filter(function (f) { var vide = !f.value.trim(); f.classList.toggle('is-invalid', vide); return vide; });
        if (bad.length) { bad[0].focus(); return; }
        var T = window.PC_T || {}, a = amounts(memory);
        var fill = function (tpl, def, v) { return (tpl || def).replace('%s', function () { return v; }); };
        var lines = memory.map(function (i) {
          return '- ' + i.qty + ' x ' + i.name + ' : ' + (i.price === null ? (T.toConfirm || 'Prix à confirmer') : ar(i.price * i.qty));
        });
        var msg = [T.oHello || 'Bonjour PCUPGRADE PRO, je souhaite commander :'].concat(lines, [
          '',
          fill(T.oName, 'Nom sur la facture : %s', oNom.value.trim()),
          fill(T.oPlace, 'Lieu de livraison : %s', oLieu.value.trim()),
          fill(T.oSub, 'Produits : %s', a.sub),
          fill(T.oFee, 'Frais coursier : %s', ar(fee)),
          fill(T.oTotal, 'Total : %s', a.total)
        ]).join('\n');
        track('whatsapp', 'commande', memory[0].id, 'bouton');
        window.open('https://wa.me/' + document.body.getAttribute('data-wa') + '?text=' + encodeURIComponent(msg), '_blank', 'noopener');
      });
      load(); render();
    } else {
      $$('[data-cart-open]').forEach(function (b) { b.hidden = true; });
    }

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
        if (isPro()) { msg.placeholder = (window.PC_T && PC_T.pfHint) || 'Produits souhaités, quantités, délai…'; }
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
        var T = window.PC_T || {};
        var fill = function (tpl, def, v) { return (tpl || def).replace('%s', v); };
        var none = T.notGiven || 'non communiqué';
        var sujetTxt = sujet.options[sujet.selectedIndex].text;
        var t = fill(T.msgHello, 'Bonjour PCUPGRADE PRO, je suis %s.', nom.value.trim()) + '\n' + fill(T.msgSubject, 'Sujet : %s', sujetTxt);
        if (isPro()) {
          t += '\n\n' + fill(T.msgProName, 'Proforma à établir au nom de : %s', pfNom.value.trim());
          t += '\n' + fill(T.msgNif, 'NIF : %s', pfNif.value.trim() || none);
          t += '\n' + fill(T.msgStat, 'STAT : %s', pfStat.value.trim() || none);
        }
        return t + '\n\n' + msg.value.trim();
      };
      $$('[data-send]', form).forEach(function (btn) {
        btn.addEventListener('click', function () {
          if (!valide()) { var bad = $('.is-invalid', form); if (bad) bad.focus(); return; }
          var typeForm = isPro() ? 'proforma' : (sujet.value === 'Demande de devis' ? 'devis' : 'contact');
          track(btn.getAttribute('data-send') === 'wa' ? 'whatsapp' : 'mail', typeForm, '', 'formulaire');
          if (btn.getAttribute('data-send') === 'wa') {
            window.open('https://wa.me/' + WA + '?text=' + encodeURIComponent(texte()), '_blank', 'noopener');
          } else {
            window.location.href = 'mailto:' + MAIL + '?subject=' + encodeURIComponent(sujet.options[sujet.selectedIndex].text) + '&body=' + encodeURIComponent(texte());
          }
        });
      });
      [nom, msg].forEach(function (f) { f.addEventListener('input', function () { f.classList.remove('is-invalid'); }); });
    }
  }

  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }
})();


/* Bouton retour en haut */
(function () {
  'use strict';
  var b = document.querySelector('.pc-top');
  if (!b) return;
  b.hidden = false;
  var ticking = false;
  function maj() { b.classList.toggle('show', window.scrollY > 500); ticking = false; }
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(maj); } }, { passive: true });
  b.addEventListener('click', function () {
    var reduit = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: 0, behavior: reduit ? 'auto' : 'smooth' });
  });
  maj();
})();
