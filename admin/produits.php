<?php
require __DIR__ . '/auth.php';

const UPLOAD_DIR = __DIR__ . '/../uploads/produits/';

/** Supprime un fichier image du dossier d'envoi (nom strictement contrôlé). */
function delete_image(?string $file): void {
    if ($file && preg_match('/^[a-f0-9]{24}\.(jpg|png|webp)$/', $file) && is_file(UPLOAD_DIR . $file)) {
        @unlink(UPLOAD_DIR . $file);
    }
}

/* ---------- Suppression (POST + jeton CSRF) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);
    $s = db()->prepare('SELECT image FROM produits WHERE id = ?');
    $s->execute([$id]);
    if ($row = $s->fetch()) {
        db()->prepare('DELETE FROM produits WHERE id = ?')->execute([$id]);
        delete_image($row['image']);
        flash('success', 'Produit supprimé.');
    }
    redirect('produits.php');
}

$errors = [];
$form = ['id' => 0, 'nom' => '', 'description' => '', 'prix' => '', 'categorie_id' => 0, 'image' => null, 'visible' => 1];

/* ---------- Chargement pour modification ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($_GET['edit'])) {
    $s = db()->prepare('SELECT * FROM produits WHERE id = ?');
    $s->execute([(int)$_GET['edit']]);
    if ($row = $s->fetch()) {
        $form = [
            'id'           => (int)$row['id'],
            'nom'          => (string)$row['nom'],
            'description'  => (string)$row['description'],
            'prix'         => $row['prix'] !== null ? (string)$row['prix'] : '',
            'categorie_id' => (int)$row['categorie_id'],
            'image'        => $row['image'],
            'visible'      => (int)$row['visible'],
        ];
    }
}

/* ---------- Enregistrement ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    csrf_verify();
    $id          = (int)($_POST['id'] ?? 0);
    $nom         = trim((string)($_POST['nom'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $prix        = str_replace([' ', "\u{00A0}"], '', trim((string)($_POST['prix'] ?? '')));
    $categorie   = (int)($_POST['categorie_id'] ?? 0);
    $visible     = isset($_POST['visible']) ? 1 : 0;
    $removeImage = isset($_POST['remove_image']);

    // L'ancienne image vient de la base, jamais du formulaire
    $oldImage = null;
    if ($id) {
        $s = db()->prepare('SELECT image FROM produits WHERE id = ?');
        $s->execute([$id]);
        $existing = $s->fetch();
        if (!$existing) {
            $errors[] = 'Produit introuvable.';
        } else {
            $oldImage = $existing['image'];
        }
    }

    if ($nom === '' || mb_strlen($nom) > 190) $errors[] = 'Le nom du produit est obligatoire (190 caractères maximum).';
    if ($prix !== '' && (!ctype_digit($prix) || strlen($prix) > 14)) $errors[] = 'Le prix doit être un nombre entier positif, en Ariary.';
    if ($categorie) {
        $s = db()->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
        $s->execute([$categorie]);
        if (!(int)$s->fetchColumn()) $categorie = 0;
    }

    // Image envoyée
    $newFile = null;
    $f = $_FILES['image'] ?? null;
    if ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "L'envoi de l'image a échoué (fichier trop lourd ou erreur du serveur).";
        } else {
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
            if (!isset($allowed[$mime]) || $f['size'] > 4 * 1024 * 1024 || @getimagesize($f['tmp_name']) === false) {
                $errors[] = 'Image invalide (JPG, PNG ou WEBP, 4 Mo maximum).';
            } else {
                $newFile = bin2hex(random_bytes(12)) . '.' . $allowed[$mime];
            }
        }
    }

    if (!$errors) {
        $image = $oldImage;
        if ($newFile !== null) {
            if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
            if (move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $newFile)) {
                $image = $newFile;
            } else {
                $errors[] = "Impossible d'enregistrer l'image (droits d'écriture sur uploads/produits/ ?).";
            }
        } elseif ($removeImage) {
            $image = null;
        }
    }

    if (!$errors) {
        $values = [$nom, $description, $prix === '' ? null : $prix, $categorie ?: null, $image, $visible];
        if ($id) {
            db()->prepare('UPDATE produits SET nom=?, description=?, prix=?, categorie_id=?, image=?, visible=? WHERE id=?')
                ->execute(array_merge($values, [$id]));
        } else {
            db()->prepare('INSERT INTO produits (nom, description, prix, categorie_id, image, visible) VALUES (?,?,?,?,?,?)')
                ->execute($values);
        }
        if ($oldImage && $oldImage !== $image) delete_image($oldImage);
        flash('success', 'Produit enregistré.');
        redirect('produits.php');
    }

    // Erreur : on remet ce que l'utilisateur avait saisi
    $form = ['id' => $id, 'nom' => $nom, 'description' => $description, 'prix' => $prix, 'categorie_id' => $categorie, 'image' => $oldImage, 'visible' => $visible];
}

$categories = db()->query('SELECT id, nom FROM categories ORDER BY nom')->fetchAll();
$products = db()->query(
    'SELECT p.*, c.nom AS categorie FROM produits p
     LEFT JOIN categories c ON c.id = p.categorie_id
     ORDER BY p.created_at DESC'
)->fetchAll();

$adminTitle  = 'Gestion des produits';
$adminActive = 'produits';
require __DIR__ . '/../includes/admin-header.php';
?>
<div class="adm-pagehead">
  <div><span class="adm-eyebrow">Catalogue</span><h1>Gestion des produits</h1><p>Ajoutez, modifiez et masquez les produits affichés sur le site.</p></div>
</div>
<?php foreach ($errors as $err): ?><div class="alert alert-danger adm-alert d-flex gap-2"><i class="bi bi-exclamation-triangle-fill"></i><span><?= e($err) ?></span></div><?php endforeach; ?>

<section class="adm-card mb-4" id="formulaire">
  <div class="adm-card-head"><h2><i class="bi <?= $form['id'] ? 'bi-pencil-square' : 'bi-plus-circle' ?> me-2"></i><?= $form['id'] ? 'Modifier le produit' : 'Ajouter un produit' ?></h2></div>
  <form method="post" enctype="multipart/form-data" class="row g-3 adm-formbody">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= (int)$form['id'] ?>">

    <div class="col-md-6">
      <label class="form-label" for="nom">Nom du produit *</label>
      <input class="form-control" id="nom" name="nom" maxlength="190" required value="<?= e($form['nom']) ?>" placeholder="Ex. DELL Latitude 7490 i5 16 Go 512 Go SSD">
    </div>
    <div class="col-md-3">
      <label class="form-label" for="prix">Prix (Ariary)</label>
      <input class="form-control" id="prix" type="number" min="0" step="1" name="prix" value="<?= e($form['prix']) ?>" placeholder="Vide = nous contacter">
    </div>
    <div class="col-md-3">
      <label class="form-label" for="categorie_id">Catégorie</label>
      <select class="form-select" id="categorie_id" name="categorie_id">
        <option value="0">Choisir</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= (int)$form['categorie_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-12">
      <label class="form-label" for="description">Description / caractéristiques</label>
      <textarea class="form-control" id="description" rows="4" name="description" placeholder="Processeur, mémoire, stockage, état, garantie…"><?= e($form['description']) ?></textarea>
    </div>
    <div class="col-md-8">
      <label class="form-label" for="image">Photo (JPG, PNG ou WEBP, 4 Mo max.)</label>
      <input class="form-control" id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" data-preview="#apercu">
      <div class="d-flex align-items-center gap-3 mt-3">
        <img id="apercu" class="adm-thumb lg" src="<?= $form['image'] ? '../uploads/produits/' . e($form['image']) : '' ?>" alt="Aperçu de la photo" <?= $form['image'] ? '' : 'hidden' ?>>
        <?php if ($form['image']): ?>
          <div class="form-check"><input class="form-check-input" type="checkbox" name="remove_image" id="remove_image"><label class="form-check-label" for="remove_image">Supprimer la photo actuelle</label></div>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-md-4 d-flex align-items-start pt-md-4">
      <div class="form-check form-switch adm-switch">
        <input class="form-check-input" type="checkbox" role="switch" name="visible" id="visible" <?= $form['visible'] ? 'checked' : '' ?>>
        <label class="form-check-label" for="visible">Afficher sur le site</label>
      </div>
    </div>
    <div class="col-12 d-flex flex-wrap gap-2">
      <button class="btn btn-adm-red"><i class="bi bi-check2 me-2"></i><?= $form['id'] ? 'Enregistrer les modifications' : 'Ajouter le produit' ?></button>
      <?php if ($form['id']): ?><a class="btn btn-adm-ghost" href="produits.php">Annuler</a><?php endif; ?>
    </div>
  </form>
</section>

<section class="adm-card">
  <div class="adm-card-head">
    <h2>Tous les produits <span class="adm-count"><?= count($products) ?></span></h2>
    <div class="d-flex flex-wrap gap-2 ms-auto">
    <select class="form-select form-select-sm w-auto" aria-label="Filtrer par catégorie" data-filter-cat="#liste">
      <option value="">Toutes les catégories</option>
      <?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['nom']) ?></option><?php endforeach; ?>
      <option value="0">Sans catégorie</option>
    </select>
    <div class="adm-search"><i class="bi bi-search"></i><input type="search" class="form-control form-control-sm" placeholder="Rechercher un produit…" aria-label="Rechercher dans la liste" data-filter-table="#liste"></div>
    </div>
  </div>
  <div class="table-responsive">
    <table class="table adm-table align-middle mb-0" id="liste" data-per-page="10">
      <thead><tr><th style="width:64px"></th><th>Produit</th><th>Catégorie</th><th>Prix</th><th>Visibilité</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        <?php foreach ($products as $p): ?>
          <tr data-categorie="<?= (int)$p['categorie_id'] ?>">
            <td><?php if ($p['image']): ?><img class="adm-thumb" src="../uploads/produits/<?= e($p['image']) ?>" alt=""><?php else: ?><span class="adm-thumb ph"><i class="bi bi-image"></i></span><?php endif; ?></td>
            <td class="fw-semibold"><?= e($p['nom']) ?></td>
            <td><?= e($p['categorie'] ?? '—') ?></td>
            <td class="text-nowrap"><?= e(price_label($p['prix'])) ?></td>
            <td><?= $p['visible'] ? '<span class="adm-badge ok">Visible</span>' : '<span class="adm-badge off">Masqué</span>' ?></td>
            <td class="text-end text-nowrap">
              <a class="btn btn-sm btn-adm-ghost" href="produits.php?edit=<?= (int)$p['id'] ?>#formulaire" title="Modifier"><i class="bi bi-pencil"></i><span class="visually-hidden">Modifier</span></a>
              <form method="post" class="d-inline" onsubmit="return confirm('Supprimer ce produit ?')">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <button class="btn btn-sm btn-adm-danger" title="Supprimer"><i class="bi bi-trash3"></i><span class="visually-hidden">Supprimer</span></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$products): ?><tr><td colspan="6"><div class="adm-empty"><i class="bi bi-box-seam"></i><p>Aucun produit pour le moment.</p></div></td></tr><?php endif; ?>
      </tbody>
    </table>
    <nav class="py-3 d-none" id="liste-pages" aria-label="Pages de la liste"><ul class="pagination pagination-sm justify-content-center flex-wrap mb-0"></ul></nav>
    <div class="adm-empty d-none" id="liste-vide"><i class="bi bi-search"></i><p>Aucun produit ne correspond à votre recherche.</p></div>
  </div>
</section>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
