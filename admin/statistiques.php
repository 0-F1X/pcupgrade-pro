<?php
require __DIR__ . '/auth.php';
require_once __DIR__ . '/../includes/stats.php';

$days = (int)($_GET['jours'] ?? 30);
if (!in_array($days, [7, 30, 90], true)) $days = 30;
$s = stats_load($days);

$adminTitle  = 'Statistiques';
$adminActive = 'stats';
require __DIR__ . '/../includes/admin-header.php';

$wa = $s['canal']['whatsapp']; $ma = $s['canal']['mail']; $tot = max(0, $s['total']);
$part = static fn(int $n): string => $tot > 0 ? round($n / $tot * 100) . ' % des demandes' : 'aucune demande';
$delta = null;
if ($s['prev'] > 0) { $delta = round(($tot - $s['prev']) / $s['prev'] * 100); }
$wd = [1 => 'Lun', 2 => 'Mar', 3 => 'Mer', 4 => 'Jeu', 5 => 'Ven', 6 => 'Sam', 7 => 'Dim'];
$hours = []; foreach ($s['hour'] as $h => $n) $hours[sprintf('%02d', $h)] = $n;
$week = []; foreach ($s['wday'] as $d => $n) $week[$wd[$d]] = $n;
$types = []; foreach (EVENT_TYPES as $k => $lab) $types[] = [$lab, $s['type'][$k]];
$srcs  = []; foreach (EVENT_SOURCES as $k => $lab) $srcs[] = [$lab, $s['source'][$k]];
?>
<div class="adm-pagehead">
  <div>
    <span class="adm-eyebrow">Administration</span>
    <h1>Statistiques</h1>
    <p>Les demandes de devis et de contact reçues par WhatsApp et par e-mail.</p>
  </div>
  <nav class="adm-period" aria-label="Période">
    <?php foreach ([7 => '7 jours', 30 => '30 jours', 90 => '90 jours'] as $d => $lab): ?>
      <a href="?jours=<?= $d ?>" class="<?= $days === $d ? 'on' : '' ?>"<?= $days === $d ? ' aria-current="page"' : '' ?>><?= e($lab) ?></a>
    <?php endforeach; ?>
  </nav>
</div>

<div class="adm-note"><i class="bi bi-info-circle"></i><span>Chaque clic sur un bouton WhatsApp ou e-mail du site, et chaque envoi du formulaire de contact, compte comme une demande lancée. Le site ne peut pas savoir si le visiteur a ensuite envoyé son message. Le suivi démarre à la mise en ligne de cette page.</span></div>

<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3"><div class="adm-stat blue"><span class="adm-stat-ico"><i class="bi bi-send"></i></span><div><small>Demandes (<?= $days ?> j)</small><strong><?= $tot ?></strong>
    <?php if ($delta !== null): ?><span class="adm-delta <?= $delta >= 0 ? 'up' : 'down' ?>"><?= $delta >= 0 ? '+' : '' ?><?= $delta ?> % vs période précédente</span><?php else: ?><span class="adm-delta">pas de période précédente</span><?php endif; ?></div></div></div>
  <div class="col-6 col-xl-3"><div class="adm-stat wa"><span class="adm-stat-ico"><i class="bi bi-whatsapp"></i></span><div><small>Par WhatsApp</small><strong><?= $wa ?></strong><span class="adm-delta"><?= e($part($wa)) ?></span></div></div></div>
  <div class="col-6 col-xl-3"><div class="adm-stat mail"><span class="adm-stat-ico"><i class="bi bi-envelope"></i></span><div><small>Par e-mail</small><strong><?= $ma ?></strong><span class="adm-delta"><?= e($part($ma)) ?></span></div></div></div>
  <div class="col-6 col-xl-3"><div class="adm-stat red"><span class="adm-stat-ico"><i class="bi bi-file-earmark-text"></i></span><div><small>Demandes de proforma</small><strong><?= (int)$s['type']['proforma'] ?></strong><span class="adm-delta"><?= e($part((int)$s['type']['proforma'])) ?></span></div></div></div>
</div>

<div class="row g-4 mb-4">
  <div class="col-xl-8">
    <section class="adm-card h-100">
      <div class="adm-card-head"><h2>Évolution des demandes</h2></div>
      <div class="adm-legend"><span><i style="background:<?= COLOR_WA ?>"></i>WhatsApp</span><span><i style="background:<?= COLOR_MAIL ?>"></i>E-mail</span></div>
      <div class="adm-chart"><?= svg_line($s['labels'], [
        ['name' => 'WhatsApp', 'color' => COLOR_WA,   'values' => $s['wa']],
        ['name' => 'E-mail',   'color' => COLOR_MAIL, 'values' => $s['mail']],
      ], 'Demandes par jour, WhatsApp et e-mail') ?></div>
    </section>
  </div>
  <div class="col-xl-4">
    <section class="adm-card h-100">
      <div class="adm-card-head"><h2>WhatsApp ou e-mail ?</h2></div>
      <div class="adm-chart sm"><div class="adm-donut"><?= svg_donut([['WhatsApp', $wa, COLOR_WA], ['E-mail', $ma, COLOR_MAIL]], 'Répartition WhatsApp et e-mail') ?></div></div>
      <div class="adm-legend justify-content-center"><span><i style="background:<?= COLOR_WA ?>"></i>WhatsApp : <?= $wa ?></span><span><i style="background:<?= COLOR_MAIL ?>"></i>E-mail : <?= $ma ?></span></div>
    </section>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-lg-4"><section class="adm-card h-100"><div class="adm-card-head"><h2>Type de demande</h2></div><?= hbars($types, COLOR_MAIL) ?></section></div>
  <div class="col-lg-4"><section class="adm-card h-100"><div class="adm-card-head"><h2>D’où viennent les clics</h2></div><?= hbars($srcs, COLOR_WA) ?></section></div>
  <div class="col-lg-4"><section class="adm-card h-100"><div class="adm-card-head"><h2>Produits les plus demandés</h2></div><?= hbars($s['products'], COLOR_PRO) ?></section></div>
</div>

<div class="row g-4">
  <div class="col-xl-8"><section class="adm-card h-100"><div class="adm-card-head"><h2>À quelle heure ?</h2></div><div class="adm-chart"><?= svg_columns($hours, COLOR_MAIL, 'Demandes par heure de la journée', ' demande(s)') ?></div></section></div>
  <div class="col-xl-4"><section class="adm-card h-100"><div class="adm-card-head"><h2>Quel jour ?</h2></div><div class="adm-chart sm"><?= svg_columns($week, COLOR_WA, 'Demandes par jour de la semaine', ' demande(s)', 360) ?></div></section></div>
</div>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
