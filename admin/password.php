<?php
require __DIR__ . '/auth.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $current = (string)($_POST['current'] ?? '');
    $new     = (string)($_POST['new'] ?? '');
    $confirm = (string)($_POST['confirm'] ?? '');

    $s = db()->prepare('SELECT password FROM admins WHERE id = ?');
    $s->execute([(int)$_SESSION['admin_id']]);
    $hash = $s->fetchColumn();

    if (!$hash || !password_verify($current, (string)$hash)) $errors[] = 'Le mot de passe actuel est incorrect.';
    if (strlen($new) < 10) $errors[] = 'Le nouveau mot de passe doit contenir au moins 10 caractères.';
    if ($new !== $confirm) $errors[] = 'Les deux nouveaux mots de passe ne sont pas identiques.';

    if (!$errors) {
        db()->prepare('UPDATE admins SET password = ? WHERE id = ?')
            ->execute([password_hash($new, PASSWORD_DEFAULT), (int)$_SESSION['admin_id']]);
        session_regenerate_id(true);
        flash('success', 'Mot de passe modifié.');
        redirect('dashboard.php');
    }
}

$adminTitle  = 'Mot de passe';
$adminActive = 'password';
require __DIR__ . '/../includes/admin-header.php';
?>
<div class="adm-pagehead"><div><span class="adm-eyebrow">Sécurité</span><h1>Changer le mot de passe</h1><p>Utilisez au moins 10 caractères, avec lettres, chiffres et symboles.</p></div></div>
<?php foreach ($errors as $err): ?><div class="alert alert-danger adm-alert d-flex gap-2"><i class="bi bi-exclamation-triangle-fill"></i><span><?= e($err) ?></span></div><?php endforeach; ?>
<section class="adm-card" style="max-width:520px">
  <form method="post" class="adm-formbody">
    <?= csrf_field() ?>
    <label class="form-label" for="current">Mot de passe actuel</label>
    <div class="adm-input mb-3"><i class="bi bi-lock"></i><input class="form-control" id="current" type="password" name="current" required autocomplete="current-password"><button type="button" class="adm-eye" data-toggle-pw="#current" aria-label="Afficher"><i class="bi bi-eye"></i></button></div>
    <label class="form-label" for="new">Nouveau mot de passe (10 caractères minimum)</label>
    <div class="adm-input mb-2"><i class="bi bi-key"></i><input class="form-control" id="new" type="password" name="new" required minlength="10" autocomplete="new-password"><button type="button" class="adm-eye" data-toggle-pw="#new" aria-label="Afficher"><i class="bi bi-eye"></i></button></div>
    <div class="adm-meter mb-3" data-meter-for="#new" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
    <label class="form-label" for="confirm">Confirmer le nouveau mot de passe</label>
    <div class="adm-input mb-4"><i class="bi bi-key-fill"></i><input class="form-control" id="confirm" type="password" name="confirm" required minlength="10" autocomplete="new-password"></div>
    <button class="btn btn-adm-red"><i class="bi bi-check2 me-2"></i>Enregistrer</button>
  </form>
</section>
<?php require __DIR__ . '/../includes/admin-footer.php'; ?>
