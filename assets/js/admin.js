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

    // Recherche dans la liste des produits
    document.querySelectorAll('[data-filter-table]').forEach(function (inp) {
      var table = document.querySelector(inp.getAttribute('data-filter-table'));
      var vide = document.querySelector(inp.getAttribute('data-filter-table') + '-vide');
      if (!table) return;
      inp.addEventListener('input', function () {
        var q = inp.value.trim().toLowerCase(), shown = 0;
        table.querySelectorAll('tbody tr').forEach(function (tr) {
          var ok = !q || tr.textContent.toLowerCase().indexOf(q) !== -1;
          tr.style.display = ok ? '' : 'none';
          if (ok) shown++;
        });
        if (vide) vide.classList.toggle('d-none', shown > 0 || !q);
      });
    });

    // Faire défiler jusqu'au formulaire lors d'une modification
    if (location.hash === '#formulaire') {
      var f = document.getElementById('formulaire');
      if (f) setTimeout(function () { f.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 100);
    }
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
