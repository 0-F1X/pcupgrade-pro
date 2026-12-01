<?php
require_once __DIR__ . '/../config/config.php';
if (!empty($_SESSION['admin_id'])) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = db()->prepare('SELECT id, nom, password FROM admins WHERE email=? LIMIT 1');
    $stmt->execute([trim($_POST['email'] ?? '')]); $admin = $stmt->fetch();
    if ($admin && password_verify($_POST['password'] ?? '', $admin['password'])) {
        session_regenerate_id(true); $_SESSION['admin_id'] = $admin['id']; $_SESSION['admin_nom'] = $admin['nom'];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Identifiants incorrects.';
}
?>
<!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Administration | PCUPGRADE PRO</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="../assets/css/style.css" rel="stylesheet"></head>
<body class="admin-login"><div class="login-card"><a class="navbar-brand fw-bold" href="../index.php"><span class="brand-red">PC</span>UPGRADE PRO</a><h1 class="h4 fw-bold mt-4">Espace administrateur</h1><p class="text-secondary">Connectez-vous pour gérer le catalogue.</p>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><label class="form-label">Adresse e-mail</label><input class="form-control mb-3" type="email" name="email" required><label class="form-label">Mot de passe</label><input class="form-control mb-4" type="password" name="password" required><button class="btn btn-red w-100">Se connecter</button></form><a class="small d-block mt-3 text-secondary" href="../index.php">← Retour au site</a></div></body></html>
