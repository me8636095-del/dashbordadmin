<?php
session_start();
require "connexion.php";

// Si déjà connecté, rediriger vers le dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashbord.php");
    exit;
}

$error_message = "";

// Traitement de la connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Identifiants par défaut sécurisés pour l'administration de Marie Ettien
    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = 'Marie Ettien';
        header("Location: dashbord.php");
        exit;
    } else {
        $error_message = "Identifiants incorrects. Veuillez réessayer.";
    }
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
    <link rel="stylesheet" href="style.css">
    
    <style>
        .login-body {
            background-color: #fdfaf6;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 0;
        }

        .login-container {
            background: white;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 15px 40px rgba(90, 59, 46, 0.08);
            border: 1px solid rgba(90, 59, 46, 0.06);
            width: 100%;
            max-width: 420px;
            text-align: center;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-logo {
            font-size: 40px;
            color: #5a3b2e;
            margin-bottom: 15px;
        }

        .login-container h2 {
            font-family: 'Outfit', sans-serif;
            color: #5a3b2e;
            font-size: 28px;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .login-subtitle {
            color: #b17a62;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
            text-align: left;
        }

        .login-form .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .login-form label {
            font-size: 13px;
            font-weight: 500;
            color: #5a3b2e;
        }

        .login-form input {
            padding: 14px;
            border-radius: 10px;
            border: 1px solid rgba(90, 59, 46, 0.15);
            background-color: #fdfaf6;
            outline: none;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .login-form input:focus {
            border-color: #5a3b2e;
            box-shadow: 0 0 0 3px rgba(90, 59, 46, 0.10);
            background-color: white;
        }

        .login-error {
            background-color: #ffe5e5;
            color: #c0392b;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login {
            background-color: #5a3b2e;
            color: white;
            padding: 14px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            border: none;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 4px 12px rgba(90, 59, 46, 0.2);
        }

        .btn-login:hover {
            background-color: #3d261d;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(90, 59, 46, 0.3);
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #b17a62;
            text-decoration: none;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            color: #5a3b2e;
            text-decoration: underline;
        }
    </style>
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

        <form action="connexion_admin.php" method="POST" class="login-form">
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

        <a href="index.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Retour au site public</a>
    </div>

</body>
</html>
