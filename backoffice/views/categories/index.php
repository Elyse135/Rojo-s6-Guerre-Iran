<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="description" content="Gestion des catégories. Liste, création, modification et suppression des catégories d'articles.">
    <title>Catégories - Administration</title>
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
            <div class="page-header">
                <h1 class="admin-title">Toutes les categories</h1>
                <a href="/admin/categories/create" class="btn btn-primary">+ Nouvelle categorie</a>
            </div>

            <?php if ($flash): ?>
                <div class="flash flash-<?= $flash['type'] ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Articles publies</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($categories)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">Aucune categorie</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?= $category['id'] ?></td>
                                <td><?= e($category['name']) ?></td>
                                <td><?= e($category['slug']) ?></td>
                                <td><?= e($category['description'] ?? '-') ?></td>
                                <td><?= (int) $category['article_count'] ?></td>
                                <td>
                                    <div class="action-btns">
                                        <a href="/admin/categories/<?= $category['id'] ?>/edit" class="btn btn-primary">Modifier</a>
                                        <form method="POST" action="/admin/categories/<?= $category['id'] ?>/delete" style="display: inline;">
                                            <button
                                                type="submit"
                                                class="btn btn-danger"
                                                onclick="return confirm('Supprimer cette categorie ? Les articles existants ne seront plus rattaches.');"
                                            >
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
