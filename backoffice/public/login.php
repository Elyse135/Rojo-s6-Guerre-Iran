<?php

define('ROOT_PATH', dirname(dirname(__DIR__)));

require_once ROOT_PATH . '/config/config.php';
require_once ROOT_PATH . '/src/Database.php';
require_once ROOT_PATH . '/src/helpers.php';
require_once ROOT_PATH . '/src/Models/User.php';

session_start();

if (isLoggedIn()) {
    redirect('/admin/');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $userModel = new User();
        $user = $userModel->authenticate($username, $password);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            redirect('/admin/');
        } else {
            $error = 'Identifiants incorrects.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Connexion - Administration</title>
    <link rel="stylesheet" href="/admin/assets/css/admin.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>Administration</h1>

            <?php if ($error): ?>
                <div class="flash flash-error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Nom d'utilisateur</label>
                    <input type="text" id="username" name="username" required
                           value="<?= e($_POST['username'] ?? '') ?>" autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary">Se connecter</button>
            </form>

            <p style="text-align: center; margin-top: 1.5rem; font-size: 0.85rem; color: #718096;">
                <a href="/" style="color: inherit;">← Retour au site</a>
            </p>
        </div>
    </div>
</body>
</html>
