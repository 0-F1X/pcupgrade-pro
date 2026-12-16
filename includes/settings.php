<?php
/* Informations de la boutique, modifiables dans l'admin (page « Informations »).
   La table est créée automatiquement ; sans base de données, les valeurs par défaut sont utilisées. */

const SETTINGS_DEFAULTS = [
    'whatsapp'  => '261349177638',
    'telephone' => '+261 34 91 776 38',
    'email'     => 'fideranaandria5@gmail.com',
    'adresse'   => '',
    'carte'     => '3G9Q+V2 Antananarivo',
    'horaires'  => '',
    'zone'      => 'Manakambahiny, Antananarivo, Madagascar',
    'coursier'  => '5000',
];

function settings_ensure(): bool {
    try { db()->query('SELECT 1 FROM parametres LIMIT 1'); return true; } catch (Throwable $t) { /* à créer */ }
    try {
        $mysql = db()->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql';
        db()->exec('CREATE TABLE IF NOT EXISTS parametres (cle VARCHAR(40) NOT NULL PRIMARY KEY, valeur VARCHAR(255) NOT NULL)' . ($mysql ? ' DEFAULT CHARSET=utf8mb4' : ''));
        return true;
    } catch (Throwable $t) {
        error_log('parametres indisponible : ' . $t->getMessage());
        return false;
    }
}

/** Valeurs enregistrées, complétées par les valeurs par défaut. */
function settings_all(): array {
    static $all = null;
    if ($all !== null) return $all;
    $all = SETTINGS_DEFAULTS;
    if (!function_exists('db') || !settings_ensure()) return $all;
    try {
        foreach (db()->query('SELECT cle, valeur FROM parametres') as $r) {
            if (isset($all[$r['cle']])) $all[$r['cle']] = (string)$r['valeur'];
        }
    } catch (Throwable $t) { error_log('parametres : ' . $t->getMessage()); }
    return $all;
}

function setting(string $key): string { return settings_all()[$key] ?? ''; }

function settings_save(array $values): bool {
    if (!settings_ensure()) return false;
    $del = db()->prepare('DELETE FROM parametres WHERE cle = ?');
    $ins = db()->prepare('INSERT INTO parametres (cle, valeur) VALUES (?, ?)');
    foreach (array_intersect_key($values, SETTINGS_DEFAULTS) as $k => $v) {
        $del->execute([$k]);
        $ins->execute([$k, $v]);
    }
    return true;
}
