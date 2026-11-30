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
    <title>Connexion Administration - Fournil D'or</title>
    
    <!-- FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    
    <!-- ICONS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    
    <!-- STYLES -->
    <link rel="stylesheet" href="../assets/css/style.css">
    
</head>
<body class="login-body">

    <div class="login-container">
        <div class="login-logo">
            <i class="fa-solid fa-bread-slice"></i>
        </div>
        <h2>Espace Admin</h2>
        <p class="login-subtitle">Connectez-vous pour gérer votre boulangerie</p>

        <?php if (!empty($error_message)): ?>
            <div class="login-error">
                <i class="fa-solid fa-circle-xmark"></i>
                <span><?php echo $error_message; ?></span>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="login-form">
            <div class="form-group">
                <label for="username"><i class="fa-solid fa-user"></i> Identifiant</label>
                <input type="text" name="username" id="username" placeholder="Ex: admin" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fa-solid fa-lock"></i> Mot de passe</label>
                <input type="password" name="password" id="password" placeholder="Votre mot de passe" required>
            </div>

            <button type="submit" class="btn-login">Se connecter</button>
        </form>

        <a href="../index.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Retour au site public</a>
    </div>

</body>
</html>
