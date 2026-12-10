<?php
// Création du PREMIER administrateur. Cette page se désactive dès qu'un compte existe.
require_once __DIR__ . '/../config/config.php';

if ((int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0) {
    http_response_code(404);
    exit('Page introuvable.');
}

$errors = [];
$nom = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $nom   = trim((string)($_POST['nom'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $pw    = (string)($_POST['password'] ?? '');
    $pw2   = (string)($_POST['password2'] ?? '');

    if ($nom === '' || mb_strlen($nom) > 120) $errors[] = 'Indiquez un nom (120 caractères maximum).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $errors[] = 'Adresse e-mail invalide.';
    if (strlen($pw) < 10) $errors[] = 'Le mot de passe doit contenir au moins 10 caractères.';
    if ($pw !== $pw2) $errors[] = 'Les deux mots de passe ne sont pas identiques.';

    if (!$errors) {
        db()->prepare('INSERT INTO admins (nom, email, password) VALUES (?, ?, ?)')
            ->execute([$nom, $email, password_hash($pw, PASSWORD_DEFAULT)]);
        redirect('index.php?created=1');
    }
}
$authTitle = 'Première installation';
require __DIR__ . '/../includes/admin-auth-head.php';
?>
    <h1>Créer l'administrateur</h1>
    <p class="adm-sub">À faire une seule fois. Supprimez ensuite le fichier <code>admin/setup.php</code>.</p>
    <?php foreach ($errors as $err): ?><div class="alert alert-danger adm-alert"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($err) ?></div><?php endforeach; ?>
    <form method="post">
      <?= csrf_field() ?>
      <label class="form-label" for="nom">Nom</label>
      <div class="adm-input mb-3"><i class="bi bi-person"></i><input class="form-control" id="nom" name="nom" required maxlength="120" value="<?= e($nom) ?>"></div>
      <label class="form-label" for="email">Adresse e-mail</label>
      <div class="adm-input mb-3"><i class="bi bi-envelope"></i><input class="form-control" id="email" type="email" name="email" required value="<?= e($email) ?>" autocomplete="username"></div>
      <label class="form-label" for="password">Mot de passe (10 caractères minimum)</label>
      <div class="adm-input mb-3"><i class="bi bi-lock"></i><input class="form-control" id="password" type="password" name="password" required minlength="10" autocomplete="new-password"><button type="button" class="adm-eye" data-toggle-pw="#password" aria-label="Afficher le mot de passe"><i class="bi bi-eye"></i></button></div>
      <label class="form-label" for="password2">Confirmer le mot de passe</label>
      <div class="adm-input mb-4"><i class="bi bi-lock-fill"></i><input class="form-control" id="password2" type="password" name="password2" required minlength="10" autocomplete="new-password"></div>
      <button class="btn btn-adm-red w-100 py-2">Créer le compte</button>
    </form>
<?php require __DIR__ . '/../includes/admin-auth-foot.php'; ?>
