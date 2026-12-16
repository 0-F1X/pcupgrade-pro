<?php
/* Suivi des demandes (WhatsApp / e-mail) et graphiques SVG de la page Statistiques. */
date_default_timezone_set('Indian/Antananarivo');

const EVENT_CANALS  = ['whatsapp' => 'WhatsApp', 'mail' => 'E-mail'];
const EVENT_TYPES   = ['commande' => 'Commande', 'devis' => 'Devis produit', 'proforma' => 'Proforma', 'contact' => 'Contact / renseignement'];
const EVENT_SOURCES = ['bouton' => 'Bouton du site', 'formulaire' => 'Formulaire de contact', 'flottant' => 'Bouton WhatsApp flottant'];
const COLOR_WA = '#12a150';
const COLOR_MAIL = '#0b72bd';
const COLOR_PRO = '#e30613';
const COLOR_GREY = '#6b7c8e';

/** Crée la table des événements si elle n'existe pas encore. */
function events_ensure(): bool {
    static $ok = null;
    if ($ok !== null) return $ok;
    try { db()->query('SELECT 1 FROM contact_events LIMIT 1'); return $ok = true; } catch (Throwable $t) { /* à créer */ }
    try {
        $sqlite = db()->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite';
        $id  = $sqlite ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT AUTO_INCREMENT PRIMARY KEY';
        $end = $sqlite ? '' : ', INDEX idx_events_date (created_at)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4';
        db()->exec("CREATE TABLE IF NOT EXISTS contact_events (id $id, canal VARCHAR(10) NOT NULL, type VARCHAR(12) NOT NULL, produit_id INT NULL, source VARCHAR(12) NOT NULL DEFAULT 'bouton', page VARCHAR(120) NOT NULL DEFAULT '', created_at DATETIME NOT NULL" . ($sqlite ? ')' : $end));
        return $ok = true;
    } catch (Throwable $t) {
        error_log('contact_events indisponible : ' . $t->getMessage());
        return $ok = false;
    }
}

function event_record(string $canal, string $type, ?int $produitId, string $source, string $page): void {
    if (!events_ensure()) return;
    db()->prepare('INSERT INTO contact_events (canal, type, produit_id, source, page, created_at) VALUES (?, ?, ?, ?, ?, ?)')
        ->execute([$canal, $type, $produitId ?: null, $source, mb_substr($page, 0, 120), date('Y-m-d H:i:s')]);
}

/** Agrège les événements des $days derniers jours (aujourd'hui compris). */
function stats_load(int $days): array {
    $start = new DateTimeImmutable('today -' . ($days - 1) . ' days');
    $prev  = $start->modify('-' . $days . ' days');
    $s = ['days' => $days, 'total' => 0, 'prev' => 0, 'canal' => ['whatsapp' => 0, 'mail' => 0],
          'type' => ['commande' => 0, 'devis' => 0, 'proforma' => 0, 'contact' => 0], 'source' => ['bouton' => 0, 'formulaire' => 0, 'flottant' => 0],
          'labels' => [], 'wa' => [], 'mail' => [], 'hour' => array_fill(0, 24, 0), 'wday' => array_fill(1, 7, 0), 'products' => []];
    if (!events_ensure()) return $s;
    $perDay = [];
    for ($i = 0; $i < $days; $i++) {
        $d = $start->modify("+$i days");
        $k = $d->format('Y-m-d');
        $perDay[$k] = ['whatsapp' => 0, 'mail' => 0];
        $s['labels'][] = $d->format('d/m');
    }
    $st = db()->prepare('SELECT canal, type, produit_id, source, created_at FROM contact_events WHERE created_at >= ? ORDER BY created_at LIMIT 50000');
    $st->execute([$start->format('Y-m-d 00:00:00')]);
    $byProduct = [];
    foreach ($st as $r) {
        $s['total']++;
        $c = isset($s['canal'][$r['canal']]) ? $r['canal'] : 'mail';
        $s['canal'][$c]++;
        if (isset($s['type'][$r['type']])) $s['type'][$r['type']]++;
        if (isset($s['source'][$r['source']])) $s['source'][$r['source']]++;
        $day = substr((string)$r['created_at'], 0, 10);
        if (isset($perDay[$day])) $perDay[$day][$c]++;
        $s['hour'][(int)substr((string)$r['created_at'], 11, 2)]++;
        $s['wday'][(int)date('N', strtotime((string)$r['created_at']))]++;
        if (!empty($r['produit_id'])) $byProduct[(int)$r['produit_id']] = ($byProduct[(int)$r['produit_id']] ?? 0) + 1;
    }
    foreach ($perDay as $v) { $s['wa'][] = $v['whatsapp']; $s['mail'][] = $v['mail']; }
    arsort($byProduct);
    $byProduct = array_slice($byProduct, 0, 6, true);
    if ($byProduct) {
        $in = implode(',', array_fill(0, count($byProduct), '?'));
        $q = db()->prepare("SELECT id, nom FROM produits WHERE id IN ($in)");
        $q->execute(array_keys($byProduct));
        $names = $q->fetchAll(PDO::FETCH_KEY_PAIR);
        foreach ($byProduct as $id => $n) $s['products'][] = [$names[$id] ?? ('Produit n° ' . $id . ' (supprimé)'), $n];
    }
    $p = db()->prepare('SELECT COUNT(*) FROM contact_events WHERE created_at >= ? AND created_at < ?');
    $p->execute([$prev->format('Y-m-d 00:00:00'), $start->format('Y-m-d 00:00:00')]);
    $s['prev'] = (int)$p->fetchColumn();
    return $s;
}

/* ===================== Graphiques SVG (sans bibliothèque externe) ===================== */

function chart_step(int $max): int {
    $raw = max(1, (int)ceil(max(1, $max) / 4));
    $base = 10 ** (int)floor(log10($raw));
    foreach ([1, 2, 3, 4, 5, 6, 8, 10] as $m) { if ($m * $base >= $raw) return (int)($m * $base); }
    return $raw;
}

/** Courbes : $series = [['name'=>, 'color'=>, 'values'=>[]], …] */
function svg_line(array $labels, array $series, string $aria): string {
    $W = 720; $H = 300; $l = 44; $r = 16; $t = 16; $b = 36;
    $max = 0; foreach ($series as $s) { $max = max($max, ...($s['values'] ?: [0])); }
    $step = chart_step($max); $ymax = $step * 4;
    $n = count($labels); $pw = $W - $l - $r; $ph = $H - $t - $b;
    $x = static fn(int $i): float => $l + ($n > 1 ? $i * $pw / ($n - 1) : $pw / 2);
    $y = static fn(float $v): float => $t + $ph - ($v / $ymax) * $ph;
    $o = '<svg viewBox="0 0 ' . $W . ' ' . $H . '" role="img" aria-label="' . e($aria) . '" xmlns="http://www.w3.org/2000/svg">';
    for ($g = 0; $g <= 4; $g++) {
        $gy = $y($g * $step);
        $o .= '<line x1="' . $l . '" x2="' . ($W - $r) . '" y1="' . $gy . '" y2="' . $gy . '" stroke="#e5ebf1" stroke-width="1"/>';
        $o .= '<text x="' . ($l - 8) . '" y="' . ($gy + 4) . '" text-anchor="end" font-size="12" fill="#6b7c8e">' . ($g * $step) . '</text>';
    }
    $every = max(1, (int)ceil($n / 8));
    foreach ($labels as $i => $lab) {
        if ($i % $every === 0) {
            $o .= '<text x="' . $x($i) . '" y="' . ($H - 12) . '" text-anchor="middle" font-size="12" fill="#6b7c8e">' . e($lab) . '</text>';
        }
    }
    foreach ($series as $s) {
        $pts = []; foreach ($s['values'] as $i => $v) $pts[] = round($x($i), 1) . ',' . round($y($v), 1);
        if ($n > 1) {
            $area = $l . ',' . ($t + $ph) . ' ' . implode(' ', $pts) . ' ' . $x($n - 1) . ',' . ($t + $ph);
            $o .= '<polygon points="' . $area . '" fill="' . $s['color'] . '" opacity="0.10"/>';
            $o .= '<polyline points="' . implode(' ', $pts) . '" fill="none" stroke="' . $s['color'] . '" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round"/>';
        }
        foreach ($s['values'] as $i => $v) {
            if ($n <= 31 || $v > 0) $o .= '<circle cx="' . round($x($i), 1) . '" cy="' . round($y($v), 1) . '" r="' . ($v > 0 ? 4 : 2.5) . '" fill="#fff" stroke="' . $s['color'] . '" stroke-width="2"><title>' . e($s['name'] . ' · ' . $labels[$i] . ' : ' . $v) . '</title></circle>';
        }
    }
    return $o . '</svg>';
}

/** Histogramme vertical : $values = [label => valeur]. */
function svg_columns(array $values, string $color, string $aria, string $unit = '', int $W = 720): string {
    $H = 260; $l = 40; $r = 12; $t = 14; $b = 32;
    $max = max(array_merge([0], array_values($values)));
    $step = chart_step($max); $ymax = $step * 4;
    $n = count($values); $pw = $W - $l - $r; $ph = $H - $t - $b; $slot = $pw / max(1, $n); $bw = min(46, $slot * 0.64);
    $o = '<svg viewBox="0 0 ' . $W . ' ' . $H . '" role="img" aria-label="' . e($aria) . '" xmlns="http://www.w3.org/2000/svg">';
    for ($g = 0; $g <= 4; $g++) {
        $gy = $t + $ph - ($g * $step / $ymax) * $ph;
        $o .= '<line x1="' . $l . '" x2="' . ($W - $r) . '" y1="' . $gy . '" y2="' . $gy . '" stroke="#e5ebf1"/>';
        $o .= '<text x="' . ($l - 8) . '" y="' . ($gy + 4) . '" text-anchor="end" font-size="12" fill="#6b7c8e">' . ($g * $step) . '</text>';
    }
    $i = 0;
    foreach ($values as $lab => $v) {
        $h = ($v / $ymax) * $ph; $x0 = $l + $i * $slot + ($slot - $bw) / 2;
        if ($v > 0) $o .= '<rect x="' . round($x0, 1) . '" y="' . round($t + $ph - $h, 1) . '" width="' . round($bw, 1) . '" height="' . round($h, 1) . '" rx="4" fill="' . $color . '"><title>' . e($lab . ' : ' . $v . $unit) . '</title></rect>';
        $o .= '<text x="' . round($x0 + $bw / 2, 1) . '" y="' . ($H - 10) . '" text-anchor="middle" font-size="12" fill="#6b7c8e">' . e((string)$lab) . '</text>';
        $i++;
    }
    return $o . '</svg>';
}

/** Anneau : $parts = [[label, valeur, couleur], …] */
function svg_donut(array $parts, string $aria): string {
    $total = array_sum(array_column($parts, 1));
    $o = '<svg viewBox="0 0 42 42" role="img" aria-label="' . e($aria) . '" xmlns="http://www.w3.org/2000/svg">';
    $o .= '<circle cx="21" cy="21" r="15.9155" fill="none" stroke="#e5ebf1" stroke-width="6"/>';
    $off = 25;
    if ($total > 0) foreach ($parts as [$lab, $v, $col]) {
        if ($v <= 0) continue;
        $pct = $v / $total * 100;
        $o .= '<circle cx="21" cy="21" r="15.9155" fill="none" stroke="' . $col . '" stroke-width="6" stroke-dasharray="' . round($pct, 3) . ' ' . round(100 - $pct, 3) . '" stroke-dashoffset="' . round($off, 3) . '"><title>' . e($lab . ' : ' . $v . ' (' . round($pct) . ' %)') . '</title></circle>';
        $off -= $pct;
    }
    $o .= '<text x="21" y="21.2" text-anchor="middle" font-size="8" font-weight="700" fill="#08233d">' . (int)$total . '</text>';
    $o .= '<text x="21" y="27" text-anchor="middle" font-size="3.4" fill="#6b7c8e">demandes</text></svg>';
    return $o;
}

/** Barres horizontales en HTML : $rows = [[label, valeur], …] */
function hbars(array $rows, string $color): string {
    if (!$rows) return '<p class="adm-chart-empty">Rien à afficher pour cette période.</p>';
    $max = max(1, ...array_column($rows, 1));
    $o = '<ul class="adm-hbars">';
    foreach ($rows as [$lab, $v]) {
        $o .= '<li><span class="lab" title="' . e($lab) . '">' . e($lab) . '</span><span class="bar"><i style="width:' . max(2, round($v / $max * 100)) . '%;background:' . $color . '"></i></span><b>' . (int)$v . '</b></li>';
    }
    return $o . '</ul>';
}
