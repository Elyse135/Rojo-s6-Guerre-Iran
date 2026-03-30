<?php

define('ROOT_PATH', dirname(dirname(dirname(__DIR__))));

require_once ROOT_PATH . '/config/config.php';
require_once ROOT_PATH . '/src/Database.php';
require_once ROOT_PATH . '/src/helpers.php';
require_once ROOT_PATH . '/src/Models/Article.php';

session_start();
requireAuth();

$articleModel = new Article();
$articles = $articleModel->getAll();
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Articles - Administration</title>
    <link rel="stylesheet" href="/admin/assets/css/admin.css">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <a href="/admin/" class="logo-text">Administration</a>
            <nav class="admin-nav">
                <a href="/admin/">Dashboard</a>
                <a href="/admin/articles/">Articles</a>
                <a href="/" target="_blank">Voir le site</a>
                <a href="/admin/logout.php">Déconnexion</a>
            </nav>
        </div>
    </header>

    <main class="admin-main">
        <div class="container">
            <div class="page-header">
                <h1 class="admin-title">Tous les articles</h1>
                <a href="/admin/articles/create.php" class="btn btn-primary">+ Nouvel article</a>
            </div>

            <?php if ($flash): ?>
                <div class="flash flash-<?= $flash['type'] ?>"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Statut</th>
                        <th>Vues</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($articles)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">Aucun article</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($articles as $article): ?>
                            <tr>
                                <td><?= $article['id'] ?></td>
                                <td><?= e($article['title']) ?></td>
                                <td><?= e($article['category_name'] ?? '-') ?></td>
                                <td>
                                    <span class="status-badge status-<?= $article['status'] ?>">
                                        <?= $article['status'] === 'published' ? 'Publié' : 'Brouillon' ?>
                                    </span>
                                </td>
                                <td><?= number_format($article['views']) ?></td>
                                <td><?= formatDate($article['created_at']) ?></td>
                                <td>
                                    <div class="action-btns">
                                        <a href="/article/<?= e($article['slug']) ?>" target="_blank" class="btn btn-secondary">Voir</a>
                                        <a href="/admin/articles/edit.php?id=<?= $article['id'] ?>" class="btn btn-primary">Modifier</a>
                                        <a href="/admin/articles/delete.php?id=<?= $article['id'] ?>"
                                           class="btn btn-danger"
                                           onclick="return confirm('Supprimer cet article ?');">Supprimer</a>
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
