<?php
/* Langues du site public : français (par défaut) et anglais.
   Les textes sont écrits en français dans les pages ; __('texte français') renvoie la version anglaise
   quand le visiteur a choisi l'anglais. Pour ajouter ou corriger une traduction, voir includes/lang-en.php. */

const SITE_LANGS = ['fr' => 'FR', 'en' => 'EN'];

function current_lang(): string {
    static $lang = null;
    if ($lang !== null) return $lang;
    $asked = $_GET['lang'] ?? null;
    if (is_string($asked) && isset(SITE_LANGS[$asked])) {
        $lang = $asked;
        if (!headers_sent()) {
            setcookie('pc_lang', $lang, ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);
        }
        return $lang;
    }
    $cookie = $_COOKIE['pc_lang'] ?? null;
    if (is_string($cookie) && isset(SITE_LANGS[$cookie])) return $lang = $cookie;
    // Par défaut : français pour tout le monde, quelle que soit la langue du navigateur
    return $lang = 'fr';
}

/** Traduit un texte français ; %s, %d… sont remplacés par les arguments. */
function __(string $fr, ...$args): string {
    static $en = null;
    $text = $fr;
    if (current_lang() === 'en') {
        if ($en === null) $en = require __DIR__ . '/lang-en.php';
        $text = $en[$fr] ?? $fr;
    }
    return $args ? vsprintf($text, $args) : $text;
}

/** Comme __(), mais protégé pour l'affichage dans une page HTML. */
function t(string $fr, ...$args): string {
    return htmlspecialchars(__($fr, ...$args), ENT_QUOTES, 'UTF-8');
}

/** Prix d'un produit : « Nous contacter » traduit quand il n'y a pas de prix. */
function price_text($prix, string $fallbackFr = 'Nous contacter'): string {
    if ($prix === null || $prix === '') return __($fallbackFr);
    return price_label($prix);
}

/** Adresse de la page actuelle dans l'autre langue. */
function lang_url(string $lang): string {
    $q = $_GET;
    $q['lang'] = $lang;
    $path = basename((string)parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH));
    return ($path !== '' ? $path : 'index.php') . '?' . http_build_query($q);
}

/** Textes utilisés par assets/js/site.js. */
function js_texts(): array {
    return [
        'lang'       => current_lang(),
        'copied'     => __('Lien copié'),
        'pfHint'     => __('Produits souhaités, quantités, délai…'),
        'msgHello'   => __('Bonjour PCUPGRADE PRO, je suis %s.'),
        'msgSubject' => __('Sujet : %s'),
        'msgProName' => __('Proforma à établir au nom de : %s'),
        'msgNif'     => __('NIF : %s'),
        'msgStat'    => __('STAT : %s'),
        'notGiven'   => __('non communiqué'),
        'fee'        => FRAIS_COURSIER,
        'toConfirm'  => __('Prix à confirmer'),
        'oHello'     => __('Bonjour %s, je souhaite commander :', SITE_NAME),
        'less'       => __('Diminuer la quantité'),
        'more'       => __('Augmenter la quantité'),
        'remove'     => __('Retirer du panier'),
        'oName'      => __('Nom sur la facture : %s'),
        'oPlace'     => __('Lieu de livraison : %s'),
        'oSub'       => __('Produits : %s'),
        'oFee'       => __('Frais coursier : %s'),
        'oTotal'     => __('Total : %s'),
    ];
}
