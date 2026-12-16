<?php
require __DIR__ . '/auth.php';
require_once __DIR__ . '/../includes/settings.php';

$errors = [];
$v = settings_all();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    foreach (array_keys(SETTINGS_DEFAULTS) as $k) {
        $v[$k] = mb_substr(trim((string)($_POST[$k] ?? '')), 0, 200);
    }
    // 034 12 345 67 ou +261 34… : on garde uniquement les chiffres, au format international
    $wa = (string)preg_replace('/\D+/', '', $v['whatsapp']);
    if (strlen($wa) === 10 && $wa[0] === '0') $wa = '261' . substr($wa, 1);
    $v['whatsapp'] = $wa;

    if (strlen($wa) < 9 || strlen($wa) > 15 || $wa[0] === '0') $errors[] = 'Le numéro WhatsApp est incorrect (exemple : 034 12 345 67).';
    if ($v['telephone'] === '') $errors[] = 'Indiquez le numéro de téléphone à afficher.';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'L’adresse e-mail est incorrecte.';
    if ($v['carte'] === '') $errors[] = 'Indiquez la position sur la carte.';
    if (!ctype_digit($v['coursier']) || (int)$v['coursier'] > 1000000) $errors[] = 'Les frais de coursier doivent être un nombre entier, sans espace (exemple : 5000).';

    if (!$errors) {
        if (settings_save($v)) {
            flash('success', 'Informations enregistrées.');
            redirect('infos.php');
        }
        $errors[] = 'Impossible d’enregistrer dans la base de données.';
    }
}

$adminTitle  = 'Informations';
$adminActive = 'infos';
require __DIR__ . '/../includes/admin-header.php';

// [libellé, icône, type, aide]
$groups = [
    'Contact' => [
        'whatsapp'  => ['Numéro WhatsApp',   'bi-whatsapp',  'tel',   'Il reçoit les devis et les commandes. Exemple : 034 12 345 67'],
        'telephone' => ['Téléphone affiché', 'bi-telephone', 'text',  'Tel qu’il apparaît sur le site. Exemple : +261 34 12 345 67'],
        'email'     => ['E-mail',            'bi-envelope',  'email', ''],
    ],
    'Local' => [
        'adresse'  => ['Adresse',               'bi-geo-alt', 'text', 'Laisser vide pour garder l’adresse actuelle.'],
        'carte'    => ['Position sur la carte', 'bi-map',     'text', 'Adresse ou Plus Code Google Maps.'],
        'horaires' => ['Horaires',              'bi-clock',   'text', 'Facultatif. Exemple : Lun–Sam, 8h–18h'],
        'zone'     => ['Texte en bas de page',  'bi-pin-map', 'text', 'Affiché à côté de « Tous droits réservés ».'],
    ],
    'Livraison' => [
        'coursier' => ['Frais de coursier (Ar)', 'bi-truck', 'number', 'Ajoutés une fois à chaque commande.'],
    ],
];
?>
<div class="adm-pagehead"><div><span class="adm-eyebrow">Réglages</span><h1>Informations de la boutique</h1><p>Ces informations s’affichent sur le site dès l’enregistrement.</p></div></div>
<?php foreach ($errors as $err): ?><div class="alert alert-danger adm-alert d-flex gap-2"><i class="bi bi-exclamation-triangle-fill"></i><span><?= e($err) ?></span></div><?php endforeach; ?>
<form method="post" style="max-width:720px">
  <?= csrf_field() ?>
  <?php foreach ($groups as $title => $fields): ?>
    <section class="adm-card mb-3">
      <div class="adm-card-head"><h2><?= e($title) ?></h2></div>
      <div class="adm-formbody">
        <?php foreach ($fields as $key => [$label, $icon, $type, $help]): ?>
          <label class="form-label" for="f-<?= e($key) ?>"><?= e($label) ?></label>
          <div class="adm-input"><i class="bi <?= e($icon) ?>"></i><input class="form-control" id="f-<?= e($key) ?>" name="<?= e($key) ?>" type="<?= e($type) ?>" value="<?= e($v[$key]) ?>" maxlength="200"<?= $type === 'number' ? ' min="0" max="1000000" step="1"' : '' ?>></div>
          <?php if ($help !== ''): ?><div class="form-text"><?= e($help) ?></div><?php endif; ?>
          <div class="mb-3"></div>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endforeach; ?>
  <button class="btn btn-adm-red"><i class="bi bi-check2 me-2"></i>Enregistrer</button>
</form>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
