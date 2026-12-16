<?php
/* Réglages et aides propres au site public (la partie admin n'utilise pas ce fichier). */
require_once __DIR__ . '/i18n.php';

require_once __DIR__ . '/settings.php';

/* Valeurs modifiables dans l'admin, page « Informations » */
if (!defined('SITE_WA'))          define('SITE_WA', setting('whatsapp'));         // WhatsApp, format international sans +
if (!defined('SITE_PHONE_LABEL')) define('SITE_PHONE_LABEL', setting('telephone'));
if (!defined('SITE_MAIL'))        define('SITE_MAIL', setting('email'));
if (!defined('SITE_PLUSCODE'))    define('SITE_PLUSCODE', setting('carte'));      // position Google Maps du local

function site_address(): string {
    $a = setting('adresse') ?: (defined('SHOP_ADDRESS') ? trim((string)SHOP_ADDRESS) : '');
    return $a !== '' ? $a : __('Local 3G9Q+V2, Antananarivo (1er étage)');
}
function map_link(): string  { return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(SITE_PLUSCODE); }
function map_embed(): string { return 'https://maps.google.com/maps?q=' . rawurlencode(SITE_PLUSCODE) . '&z=17&output=embed'; }
function site_hours(): string   { return setting('horaires') ?: (defined('SHOP_HOURS') ? trim((string)SHOP_HOURS) : ''); }

function wa_link(string $productName = '', string $custom = ''): string {
    if ($custom !== '') {
        $message = $custom;
    } elseif ($productName !== '') {
        $message = __('Bonjour %s, je souhaite un devis pour : %s', SITE_NAME, $productName);
    } else {
        $message = __('Bonjour %s, je souhaite avoir des informations sur vos produits.', SITE_NAME);
    }
    return 'https://wa.me/' . SITE_WA . '?text=' . rawurlencode($message);
}

/* Frais de coursier ajoutés à chaque commande (en ariary) */
if (!defined('FRAIS_COURSIER'))   define('FRAIS_COURSIER', (int)setting('coursier'));

function ariary(int $n): string { return number_format($n, 0, ',', ' ') . ' Ar'; }

/* Lien « Ajouter au panier » (site.js) ; sans JavaScript, WhatsApp s'ouvre avec le message à compléter. */
function order_attrs(array $product): string {
    $prix = ($product['prix'] === null || $product['prix'] === '') ? '' : (string)(int)$product['prix'];
    $msg = __('Bonjour %s, je souhaite commander : %s', SITE_NAME, $product['nom']) . "\n"
         . __('Nom sur la facture : %s', '') . "\n"
         . __('Lieu de livraison : %s', '') . "\n"
         . __('Frais coursier : %s', ariary(FRAIS_COURSIER));
    return ' href="' . e(wa_link('', $msg)) . '" target="_blank" rel="noopener"'
         . ' data-order data-product="' . (int)$product['id'] . '" data-name="' . e($product['nom']) . '" data-price="' . $prix . '"';
}

function img_url(?string $file): string {
    return $file ? 'uploads/produits/' . rawurlencode($file) : '';
}

/* Icône Bootstrap Icons selon le nom de la catégorie */
function cat_icon(string $name): string {
    $n = mb_strtolower($name);
    if (str_contains($n, 'portable'))                         return 'bi-laptop';
    if (str_contains($n, 'bureau') && str_contains($n, 'ordinateur')) return 'bi-pc-display';
    if (str_contains($n, 'ordinateur'))                       return 'bi-pc-display';
    if (str_contains($n, 'table') || str_contains($n, 'mobilier') || str_contains($n, 'chaise')) return 'bi-layout-sidebar-inset';
    if (str_contains($n, 'imprim'))                           return 'bi-printer';
    if (str_contains($n, 'réseau') || str_contains($n, 'reseau')) return 'bi-router';
    if (str_contains($n, 'écran') || str_contains($n, 'ecran')) return 'bi-display';
    if (str_contains($n, 'matériel') || str_contains($n, 'materiel') || str_contains($n, 'inform')) return 'bi-keyboard';
    return 'bi-box-seam';
}

function product_ref(int $id): string { return 'PCU-' . str_pad((string)$id, 4, '0', STR_PAD_LEFT); }

/* Version du fichier pour forcer le rafraîchissement du cache après une mise à jour */
function asset_v(string $path): string {
    $f = dirname(__DIR__) . '/' . $path;
    return $path . (is_file($f) ? '?v=' . filemtime($f) : '');
}
