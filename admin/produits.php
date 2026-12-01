<?php
require __DIR__ . '/auth.php';
$errors=[]; $editing=null;
if (isset($_GET['edit'])) { $s=db()->prepare('SELECT * FROM produits WHERE id=?'); $s->execute([(int)$_GET['edit']]); $editing=$s->fetch(); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $id=(int)($_POST['id']??0); $nom=trim($_POST['nom']??''); $description=trim($_POST['description']??'');
    $prix=trim($_POST['prix']??''); $categorie=(int)($_POST['categorie_id']??0); $visible=isset($_POST['visible'])?1:0; $image=$_POST['ancienne_image']??null;
    if ($nom==='') $errors[]='Le nom du produit est obligatoire.';
    if ($prix!=='' && (!is_numeric($prix) || (float)$prix<0)) $errors[]='Le prix doit être un nombre positif.';
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error']===UPLOAD_ERR_OK) {
        $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
        $mime=mime_content_type($_FILES['image']['tmp_name']);
        if (!isset($allowed[$mime]) || $_FILES['image']['size']>4*1024*1024) $errors[]='Image invalide (JPG, PNG ou WEBP, 4 Mo maximum).';
        else {
            $image=bin2hex(random_bytes(12)).'.'.$allowed[$mime];
            if (!is_dir(__DIR__.'/../uploads/produits')) mkdir(__DIR__.'/../uploads/produits',0755,true);
            move_uploaded_file($_FILES['image']['tmp_name'],__DIR__.'/../uploads/produits/'.$image);
        }
    }
    if (!$errors) {
        if ($id) { $s=db()->prepare('UPDATE produits SET nom=?,description=?,prix=?,categorie_id=?,image=?,visible=? WHERE id=?'); $s->execute([$nom,$description,$prix===''?null:$prix,$categorie?:null,$image,$visible,$id]); }
        else { $s=db()->prepare('INSERT INTO produits(nom,description,prix,categorie_id,image,visible) VALUES(?,?,?,?,?,?)'); $s->execute([$nom,$description,$prix===''?null:$prix,$categorie?:null,$image,$visible]); }
        header('Location: produits.php?saved=1'); exit;
    }
}
if (isset($_GET['delete'])) { db()->prepare('DELETE FROM produits WHERE id=?')->execute([(int)$_GET['delete']]); header('Location: produits.php'); exit; }
$categories=db()->query('SELECT * FROM categories ORDER BY nom')->fetchAll();
$products=db()->query('SELECT p.*,c.nom AS categorie FROM produits p LEFT JOIN categories c ON c.id=p.categorie_id ORDER BY p.created_at DESC')->fetchAll();
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Gestion des produits</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../assets/css/style.css" rel="stylesheet"></head><body>
<nav class="navbar bg-white border-bottom"><div class="container"><a class="navbar-brand fw-bold" href="dashboard.php"><span class="brand-red">PC</span>UPGRADE PRO</a><a href="logout.php" class="btn btn-outline-dark btn-sm">Déconnexion</a></div></nav>
<div class="container py-4"><a href="dashboard.php" class="small text-secondary">← Tableau de bord</a><h1 class="h2 fw-bold my-3">Gestion des produits</h1>
<?php if(isset($_GET['saved'])): ?><div class="alert alert-success">Produit enregistré.</div><?php endif; ?><?php foreach($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<div class="admin-form mb-5"><h2 class="h5 fw-bold"><?= $editing?'Modifier le produit':'Ajouter un produit' ?></h2>
<form method="post" enctype="multipart/form-data" class="row g-3"><input type="hidden" name="id" value="<?= (int)($editing['id']??0) ?>"><input type="hidden" name="ancienne_image" value="<?= e($editing['image']??'') ?>">
<div class="col-md-6"><label class="form-label">Nom du produit *</label><input class="form-control" name="nom" required value="<?= e($editing['nom']??'') ?>"></div>
<div class="col-md-3"><label class="form-label">Prix (Ariary)</label><input class="form-control" type="number" min="0" step="1" name="prix" value="<?= e(isset($editing['prix'])?(string)$editing['prix']:'') ?>" placeholder="Vide = nous contacter"></div>
<div class="col-md-3"><label class="form-label">Catégorie</label><select class="form-select" name="categorie_id"><option value="0">Choisir</option><?php foreach($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)($editing['categorie_id']??0)===(int)$c['id']?'selected':'' ?>><?= e($c['nom']) ?></option><?php endforeach; ?></select></div>
<div class="col-12"><label class="form-label">Description / caractéristiques</label><textarea class="form-control" rows="3" name="description"><?= e($editing['description']??'') ?></textarea></div>
<div class="col-md-8"><label class="form-label">Photo (JPG, PNG ou WEBP — 4 Mo max.)</label><input class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp"></div>
<div class="col-md-4 d-flex align-items-end"><div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="visible" id="visible" <?= !isset($editing['visible']) || $editing['visible']?'checked':'' ?>><label class="form-check-label" for="visible">Afficher sur le site</label></div></div>
<div class="col-12"><button class="btn btn-red"><?= $editing?'Enregistrer les modifications':'Ajouter le produit' ?></button><?php if($editing): ?> <a class="btn btn-outline-secondary" href="produits.php">Annuler</a><?php endif; ?></div></form></div>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Produit</th><th>Catégorie</th><th>Prix</th><th>Visibilité</th><th>Actions</th></tr></thead><tbody>
<?php foreach($products as $p): ?><tr><td class="fw-semibold"><?= e($p['nom']) ?></td><td><?= e($p['categorie']??'—') ?></td><td><?= $p['prix']!==null?number_format((float)$p['prix'],0,',',' ').' Ar':'Nous contacter' ?></td><td><?= $p['visible']?'Visible':'Masqué' ?></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-dark" href="produits.php?edit=<?= (int)$p['id'] ?>">Modifier</a> <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ce produit ?')" href="produits.php?delete=<?= (int)$p['id'] ?>">Supprimer</a></td></tr><?php endforeach; ?>
<?php if(!$products): ?><tr><td colspan="5" class="text-secondary">Aucun produit pour le moment.</td></tr><?php endif; ?>
</tbody></table></div></div></body></html>
