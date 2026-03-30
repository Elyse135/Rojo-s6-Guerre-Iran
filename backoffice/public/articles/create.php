<?php

define('ROOT_PATH', dirname(dirname(dirname(__DIR__))));

require_once ROOT_PATH . '/config/config.php';
require_once ROOT_PATH . '/src/Database.php';
require_once ROOT_PATH . '/src/helpers.php';
require_once ROOT_PATH . '/src/Models/Article.php';
require_once ROOT_PATH . '/src/Models/Category.php';

session_start();
requireAuth();

$articleModel = new Article();
$categoryModel = new Category();
$categories = $categoryModel->getAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($title)) {
        $errors[] = 'Le titre est requis.';
    }
    if (empty($content)) {
        $errors[] = 'Le contenu est requis.';
    }

    $image = null;
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (in_array($_FILES['image']['type'], $allowed)) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('article_') . '.' . $ext;
            $destination = ROOT_PATH . '/frontoffice/public/uploads/' . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                $image = $filename;
            }
        } else {
            $errors[] = 'Format d\'image non autorisé (JPG, PNG, WebP).';
        }
    }

    if (empty($errors)) {
        $articleModel->create([
            'title'            => $title,
            'slug'             => $slug ?: slugify($title),
            'excerpt'          => $excerpt,
            'content'          => $content,
            'image'            => $image,
            'image_alt'        => $image_alt,
            'meta_title'       => $meta_title,
            'meta_description' => $meta_description,
            'category_id'      => $category_id ?: null,
            'author_id'        => $_SESSION['user_id'],
            'status'           => $status
        ]);

        setFlash('success', 'Article créé avec succès.');
        redirect('/admin/articles/');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Nouvel article - Administration</title>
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
            <h1 class="admin-title">Nouvel article</h1>

            <?php if (!empty($errors)): ?>
                <div class="flash flash-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
                <div class="form-group">
                    <label for="title">Titre *</label>
                    <input type="text" id="title" name="title" required
                           value="<?= e($_POST['title'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="slug">Slug (URL)</label>
                    <input type="text" id="slug" name="slug"
                           value="<?= e($_POST['slug'] ?? '') ?>">
                    <small>Laissez vide pour générer automatiquement</small>
                </div>

                <div class="form-group">
                    <label for="category_id">Catégorie</label>
                    <select id="category_id" name="category_id">
                        <option value="">-- Sélectionner --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"
                                <?= ($_POST['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                <?= e($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="excerpt">Extrait / Chapô</label>
                    <textarea id="excerpt" name="excerpt" rows="3"><?= e($_POST['excerpt'] ?? '') ?></textarea>
                </div>

                <div class="form-group">
                    <label for="content">Contenu *</label>
                    <textarea id="content" name="content" rows="15" required><?= e($_POST['content'] ?? '') ?></textarea>
                    <small>Vous pouvez utiliser du HTML (h2, h3, p, ul, img...)</small>
                </div>

                <div class="form-group">
                    <label for="image">Image principale</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                </div>

                <div class="form-group">
                    <label for="image_alt">Texte alternatif de l'image (SEO)</label>
                    <input type="text" id="image_alt" name="image_alt"
                           value="<?= e($_POST['image_alt'] ?? '') ?>">
                </div>

                <h3 class="form-section-title">SEO</h3>

                <div class="form-group">
                    <label for="meta_title">Meta Title</label>
                    <input type="text" id="meta_title" name="meta_title" maxlength="70"
                           value="<?= e($_POST['meta_title'] ?? '') ?>">
                    <small>Max 70 caractères. Laissez vide pour utiliser le titre.</small>
                </div>

                <div class="form-group">
                    <label for="meta_description">Meta Description</label>
                    <textarea id="meta_description" name="meta_description" rows="2" maxlength="160"><?= e($_POST['meta_description'] ?? '') ?></textarea>
                    <small>Max 160 caractères.</small>
                </div>

                <div class="form-group">
                    <label for="status">Statut</label>
                    <select id="status" name="status">
                        <option value="draft" <?= ($_POST['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Brouillon</option>
                        <option value="published" <?= ($_POST['status'] ?? '') === 'published' ? 'selected' : '' ?>>Publié</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Créer l'article</button>
                    <a href="/admin/articles/" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
