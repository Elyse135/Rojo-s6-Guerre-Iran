<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="description" content="Connexion à l'administration. Accès réservé aux administrateurs du site.">
    <title>Connexion - Administration</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='75' font-size='75' font-weight='bold'>⚙</text></svg>">
    <link rel="stylesheet" href="<?= e(assetUrl('/admin/static/css/admin.css')) ?>">
</head>
<body>
    <main class="login-container" role="main" aria-labelledby="login-title">
        <div class="login-box">
            <h1 id="login-title">Administration</h1>

            <?php if ($error): ?>
                <div class="flash flash-error"><?= e($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="/admin/login">
                <div class="form-group">
                    <label for="username">Nom d'utilisateur</label>
                    <input type="text" id="username" name="username" required
                           value="<?= e($oldUsername ?? '') ?>" autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary">Se connecter</button>
            </form>

            <p style="text-align: center; margin-top: 1.5rem; font-size: 0.85rem; color: var(--color-text);">
                <a href="/" style="color: inherit;">← Retour au site</a>
            </p>
        </div>
    </main>
</body>
</html>
