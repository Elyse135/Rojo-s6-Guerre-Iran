<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="description" content="<?= $category ? 'Modification' : 'Création' ?> d'une catégorie. Gérez le nom et la description de base.">
    <title><?= $category ? 'Éditer' : 'Créer' ?> une catégorie - Administration</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='75' font-size='75' font-weight='bold'>⚙</text></svg>">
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
                <a href="/" target="_blank" rel="noopener noreferrer">Voir le site</a>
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
