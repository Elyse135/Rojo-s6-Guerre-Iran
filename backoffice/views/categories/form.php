<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= $category ? 'Editer' : 'Creer' ?> une categorie - Administration</title>
    <link rel="stylesheet" href="<?= e(assetUrl('/admin/static/css/admin.css')) ?>">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <span class="logo-text">Administration</span>
            <nav class="admin-nav">
                <a href="/admin">Dashboard</a>
                <a href="/admin/articles">Articles</a>
                <a href="/admin/categories">Categories</a>
                <a href="/" target="_blank">Voir le site</a>
                <a href="/admin/logout">Deconnexion</a>
            </nav>
        </div>
    </header>

    <main class="admin-main">
        <div class="container">
            <h1 class="admin-title"><?= $category ? 'Editer' : 'Creer' ?> une categorie</h1>

            <?php if (!empty($errors)): ?>
                <div class="flash flash-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" class="admin-form">
                <div class="form-group">
                    <label for="name">Nom *</label>
                    <input type="text" id="name" name="name" required
                           value="<?= e($category['name'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="slug">Slug (URL)</label>
                    <input type="text" id="slug" name="slug"
                           value="<?= e($category['slug'] ?? '') ?>">
                    <small>Laissez vide pour generer automatiquement</small>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5"><?= e($category['description'] ?? '') ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><?= $category ? 'Mettre a jour' : 'Creer' ?> la categorie</button>
                    <a href="/admin/categories" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
