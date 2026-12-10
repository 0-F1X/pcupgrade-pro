<?php
require __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $action = (string)($_POST['action'] ?? '');
    $id     = (int)($_POST['id'] ?? 0);
    $nom    = trim((string)($_POST['nom'] ?? ''));

    try {
        if ($action === 'add' || $action === 'rename') {
            if ($nom === '' || mb_strlen($nom) > 120) {
                flash('danger', 'Le nom de la catégorie est obligatoire (120 caractères maximum).');
            } elseif ($action === 'add') {
                db()->prepare('INSERT INTO categories (nom) VALUES (?)')->execute([$nom]);
                flash('success', 'Catégorie ajoutée.');
            } else {
                db()->prepare('UPDATE categories SET nom = ? WHERE id = ?')->execute([$nom, $id]);
                flash('success', 'Catégorie renommée.');
            }
        } elseif ($action === 'delete') {
            // Les produits de cette catégorie passent en « sans catégorie »
            db()->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
            flash('success', 'Catégorie supprimée.');
        }
    } catch (PDOException $ex) {
        if ($ex->getCode() === '23000') {
            flash('danger', 'Une catégorie porte déjà ce nom.');
        } else {
            throw $ex;
        }
    }
    redirect('categories.php');
}

$categories = db()->query(
    'SELECT c.id, c.nom, COUNT(p.id) AS nb
     FROM categories c LEFT JOIN produits p ON p.categorie_id = c.id
     GROUP BY c.id, c.nom ORDER BY c.nom'
)->fetchAll();

$adminTitle  = 'Catégories';
$adminActive = 'categories';
require __DIR__ . '/../includes/admin-header.php';
?>
<div class="adm-pagehead"><div><span class="adm-eyebrow">Catalogue</span><h1>Catégories</h1><p>Organisez vos produits pour que vos clients les trouvent facilement.</p></div></div>

<section class="adm-card mb-4">
  <div class="adm-card-head"><h2>Ajouter une catégorie</h2></div>
  <form method="post" class="row g-2 adm-formbody">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <div class="col-md-7"><input class="form-control" name="nom" maxlength="120" required placeholder="Ex. Écrans, Imprimantes…" aria-label="Nom de la catégorie"></div>
    <div class="col-auto"><button class="btn btn-adm-red"><i class="bi bi-plus-lg me-2"></i>Ajouter</button></div>
  </form>
</section>

<section class="adm-card">
  <div class="adm-card-head"><h2>Toutes les catégories <span class="adm-count"><?= count($categories) ?></span></h2></div>
  <div class="table-responsive">
    <table class="table adm-table align-middle mb-0">
      <thead><tr><th>Nom</th><th style="width:110px">Produits</th><th style="width:130px" class="text-end">Actions</th></tr></thead>
      <tbody>
        <?php foreach ($categories as $c): ?>
          <tr>
            <td>
              <form method="post" class="d-flex gap-2">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="rename">
                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <input class="form-control form-control-sm" name="nom" maxlength="120" required value="<?= e($c['nom']) ?>" aria-label="Nom">
                <button class="btn btn-sm btn-adm-ghost" title="Renommer"><i class="bi bi-check2"></i><span class="d-none d-md-inline ms-1">Renommer</span></button>
              </form>
            </td>
            <td><span class="adm-badge info"><?= (int)$c['nb'] ?></span></td>
            <td class="text-end">
              <form method="post" onsubmit="return confirm('Supprimer cette catégorie ? Ses produits resteront dans le catalogue, sans catégorie.')">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <button class="btn btn-sm btn-adm-danger" title="Supprimer"><i class="bi bi-trash3"></i><span class="visually-hidden">Supprimer</span></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$categories): ?><tr><td colspan="3"><div class="adm-empty"><i class="bi bi-tags"></i><p>Aucune catégorie.</p></div></td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
