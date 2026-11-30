<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/functions.php';

if (is_admin()) {
    header('Location: index.php');
    exit;
}

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post('username') === ADMIN_USER && post('password') === ADMIN_PASSWORD) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        header('Location: index.php');
        exit;
    }
    $error_message = 'Identifiants incorrects. Veuillez réessayer.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Fournil D'or</title>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-body">

    <main class="login-container">
        <div class="login-visuel">
            <img class="logo-or" src="../assets/img/logo-or.png" alt="Fournil D'or">
            <img class="arche" src="../assets/img/vitrine/pains-aux-raisins.jpg" alt="">
        </div>
        <div class="login-formulaire">
            <h1>Espace admin</h1>
            <p>Connectez-vous pour gérer la boulangerie.</p>

            <?php if ($error_message !== ''): ?>
                <div class="login-error" role="alert"><?= e($error_message) ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <label>Identifiant<input type="text" name="username" autocomplete="username" required autofocus></label>
                <label>Mot de passe<input type="password" name="password" autocomplete="current-password" required></label>
                <button type="submit" class="bouton bouton-plein">Se connecter</button>
            </form>

            <a href="../index.php" class="back-link">Retour au site</a>
        </div>
    </main>

</body>
</html>
