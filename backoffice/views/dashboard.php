<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Dashboard - Administration</title>
    <link rel="stylesheet" href="/admin/static/css/admin.css">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <a href="/admin" class="logo-text">Administration</a>
            <nav class="admin-nav">
                <a href="/admin">Dashboard</a>
                <a href="/admin/articles">Articles</a>
                <a href="/" target="_blank">Voir le site</a>
                <a href="/admin/logout">Déconnexion</a>
            </nav>
        </div>
    </header>

    <main class="admin-main">
        <div class="container">
            <h1 class="admin-title">Bienvenue, <?= e($username ?? '') ?></h1>

            <?php if ($flash): ?>
                <div class="flash flash-<?= $flash['type'] ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Articles publiés</h3>
                    <p class="stat-number"><?= $totalArticles ?></p>
                </div>
                <div class="stat-card">
                    <h3>Catégories</h3>
                    <p class="stat-number"><?= count($categories) ?></p>
                </div>
            </div>

            <div class="quick-actions">
                <a href="/admin/articles/create" class="btn btn-primary">+ Nouvel article</a>
            </div>

            <h2 class="section-title">Articles récents</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Date</th>
                        <th>Vues</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentArticles as $article): ?>
                        <tr>
                            <td><a href="/admin/articles/<?= $article['id'] ?>/edit"><?= e($article['title']) ?></a></td>
                            <td><?= e($article['category_name'] ?? '-') ?></td>
                            <td><?= formatDate($article['published_at']) ?></td>
                            <td><?= number_format($article['views']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
