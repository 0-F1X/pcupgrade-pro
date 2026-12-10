<?php
require_once __DIR__ . '/../config/config.php';

if (!empty($_SESSION['admin_id'])) {
    redirect('dashboard.php');
}

$error = '';
$hasAdmin = (int)db()->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    if (login_blocked()) {
        $error = 'Trop de tentatives. Réessayez dans 15 minutes.';
    } else {
        $stmt = db()->prepare('SELECT id, nom, password FROM admins WHERE email = ? LIMIT 1');
        $stmt->execute([trim((string)($_POST['email'] ?? ''))]);
        $admin = $stmt->fetch();

        // On vérifie toujours un hash, pour ne pas révéler si l'e-mail existe
        $hash = $admin['password'] ?? password_hash('inexistant', PASSWORD_DEFAULT);
        $ok = password_verify((string)($_POST['password'] ?? ''), $hash) && $admin;

        if ($ok) {
            login_clear();
            session_regenerate_id(true);
            $_SESSION['admin_id']  = $admin['id'];
            $_SESSION['admin_nom'] = $admin['nom'];
            $_SESSION['last_seen'] = time();
            redirect('dashboard.php');
        }
        login_failed();
        $error = 'Identifiants incorrects.';
    }
}
$authTitle = 'Connexion administrateur';
require __DIR__ . '/../includes/admin-auth-head.php';
?>
    <h1>Espace administrateur</h1>
    <p class="adm-sub">Connectez-vous pour gérer le catalogue.</p>

    <?php if (isset($_GET['created'])): ?><div class="alert alert-success adm-alert"><i class="bi bi-check-circle-fill me-2"></i>Compte créé. Vous pouvez vous connecter.</div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger adm-alert"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($error) ?></div><?php endif; ?>
    <?php if (!$hasAdmin): ?><div class="alert alert-info adm-alert">Aucun administrateur n'existe encore. <a href="setup.php">Créer le premier compte</a>.</div><?php endif; ?>

    <form method="post" novalidate>
      <?= csrf_field() ?>
      <label class="form-label" for="email">Adresse e-mail</label>
      <div class="adm-input mb-3"><i class="bi bi-envelope"></i><input class="form-control" id="email" type="email" name="email" required autocomplete="username" autofocus></div>
      <label class="form-label" for="password">Mot de passe</label>
      <div class="adm-input mb-4"><i class="bi bi-lock"></i><input class="form-control" id="password" type="password" name="password" required autocomplete="current-password"><button type="button" class="adm-eye" data-toggle-pw="#password" aria-label="Afficher le mot de passe"><i class="bi bi-eye"></i></button></div>
      <button class="btn btn-adm-red w-100 py-2"><i class="bi bi-box-arrow-in-right me-2"></i>Se connecter</button>
    </form>
    <a class="adm-back" href="../index.php"><i class="bi bi-arrow-left me-1"></i>Retour au site</a>
<?php require __DIR__ . '/../includes/admin-auth-foot.php'; ?>
