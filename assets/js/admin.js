/* PCUPGRADE PRO : petits comportements de l'administration (tout est facultatif). */
(function () {
  'use strict';
  function init() {
    // Afficher / masquer un mot de passe
    document.querySelectorAll('[data-toggle-pw]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var input = document.querySelector(btn.getAttribute('data-toggle-pw'));
        if (!input) return;
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        var i = btn.querySelector('i');
        if (i) i.className = 'bi ' + (show ? 'bi-eye-slash' : 'bi-eye');
        btn.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
      });
    });

    // Indicateur de solidité du nouveau mot de passe
    document.querySelectorAll('[data-meter-for]').forEach(function (m) {
      var input = document.querySelector(m.getAttribute('data-meter-for'));
      if (!input) return;
      input.addEventListener('input', function () {
        var v = input.value, s = 0;
        if (v.length >= 10) s++;
        if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++;
        if (/\d/.test(v)) s++;
        if (/[^A-Za-z0-9]/.test(v) || v.length >= 16) s++;
        m.setAttribute('data-level', v ? s : 0);
      });
    });

    // Aperçu de la photo choisie
    document.querySelectorAll('input[type=file][data-preview]').forEach(function (inp) {
      var img = document.querySelector(inp.getAttribute('data-preview'));
      if (!img) return;
      inp.addEventListener('change', function () {
        var f = inp.files && inp.files[0];
        if (!f || !/^image\//.test(f.type)) return;
        img.src = URL.createObjectURL(f);
        img.hidden = false;
      });
    });

    // Recherche et pagination dans la liste des produits
    document.querySelectorAll('[data-filter-table]').forEach(function (inp) {
      var sel = inp.getAttribute('data-filter-table');
      var table = document.querySelector(sel);
      var vide = document.querySelector(sel + '-vide');
      var nav = document.querySelector(sel + '-pages');
      if (!table) return;
      var rows = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));
      var perPage = parseInt(table.getAttribute('data-per-page'), 10) || 0;
      var cat = document.querySelector('[data-filter-cat="' + sel + '"]');
      var key = 'adm_page' + sel, page = 1;
      try {
        page = parseInt(sessionStorage.getItem(key), 10) || 1;
        if (cat) { cat.value = sessionStorage.getItem(key + '_cat') || ''; if (cat.selectedIndex < 0) cat.value = ''; }
      } catch (e) { /* page 1, toutes les catégories */ }

      var render = function () {
        var q = inp.value.trim().toLowerCase();
        var c = cat ? cat.value : '';
        var found = rows.filter(function (tr) {
          return (!c || tr.getAttribute('data-categorie') === c) && (!q || tr.textContent.toLowerCase().indexOf(q) !== -1);
        });
        var pages = perPage ? Math.max(1, Math.ceil(found.length / perPage)) : 1;
        page = Math.min(Math.max(1, page), pages);
        var shown = perPage ? found.slice((page - 1) * perPage, page * perPage) : found;
        rows.forEach(function (tr) { tr.style.display = shown.indexOf(tr) !== -1 ? '' : 'none'; });
        if (vide) vide.classList.toggle('d-none', found.length > 0 || (!q && !c));
        try { sessionStorage.setItem(key, page); } catch (e) { /* non mémorisé */ }
        if (!nav) return;
        nav.classList.toggle('d-none', pages < 2);
        var ul = nav.querySelector('ul');
        ul.textContent = '';
        var add = function (label, target, off, active, name) {
          var li = document.createElement('li'), btn = document.createElement('button');
          li.className = 'page-item' + (off ? ' disabled' : '') + (active ? ' active' : '');
          btn.type = 'button'; btn.className = 'page-link'; btn.textContent = label; btn.disabled = off;
          if (name) btn.setAttribute('aria-label', name);
          if (active) btn.setAttribute('aria-current', 'page');
          btn.addEventListener('click', function () { page = target; render(); });
          li.appendChild(btn); ul.appendChild(li);
        };
        add('‹', page - 1, page === 1, false, 'Page précédente');
        for (var i = 1; i <= pages; i++) add(String(i), i, false, i === page);
        add('›', page + 1, page === pages, false, 'Page suivante');
      };
      inp.addEventListener('input', function () { page = 1; render(); });
      if (cat) cat.addEventListener('change', function () {
        page = 1;
        try { sessionStorage.setItem(key + '_cat', cat.value); } catch (e) { /* non mémorisé */ }
        render();
      });
      render();
    });

    // Faire défiler jusqu'au formulaire lors d'une modification
    if (location.hash === '#formulaire') {
      var f = document.getElementById('formulaire');
      if (f) setTimeout(function () { f.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 100);
    }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
