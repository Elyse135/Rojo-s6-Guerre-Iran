<?php

define('ROOT_PATH', dirname(dirname(dirname(__DIR__))));

require_once ROOT_PATH . '/config/config.php';
require_once ROOT_PATH . '/src/Database.php';
require_once ROOT_PATH . '/src/helpers.php';
require_once ROOT_PATH . '/src/Models/Article.php';
require_once ROOT_PATH . '/src/Models/Category.php';

session_start();
requireAuth();

$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    redirect('/admin/articles/');
}

$articleModel = new Article();
$categoryModel = new Category();

$article = $articleModel->getById($id);
if (!$article) {
    setFlash('error', 'Article introuvable.');
    redirect('/admin/articles/');
}

$categories = $categoryModel->getAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = $_POST['category_id'] ?? null;
    $status = $_POST['status'] ?? 'draft';
    $meta_title = trim($_POST['meta_title'] ?? '');
    $meta_description = trim($_POST['meta_description'] ?? '');
    $image_alt = trim($_POST['image_alt'] ?? '');

    if (empty($title)) {
        $errors[] = 'Le titre est requis.';
    }
    if (empty($content)) {
        $errors[] = 'Le contenu est requis.';
    }

    $image = $article['image'];
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (in_array($_FILES['image']['type'], $allowed)) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('article_') . '.' . $ext;
            $destination = ROOT_PATH . '/frontoffice/public/uploads/' . $filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                if ($article['image'] && file_exists(ROOT_PATH . '/frontoffice/public/uploads/' . $article['image'])) {
                    unlink(ROOT_PATH . '/frontoffice/public/uploads/' . $article['image']);
                }
                $image = $filename;
            }
        } else {
            $errors[] = 'Format d\'image non autorisé (JPG, PNG, WebP).';
        }
    }

    if (empty($errors)) {
        $articleModel->update($id, [
            'title'            => $title,
            'slug'             => $slug ?: slugify($title),
            'excerpt'          => $excerpt,
            'content'          => $content,
            'image'            => $image,
            'image_alt'        => $image_alt,
            'meta_title'       => $meta_title,
            'meta_description' => $meta_description,
            'category_id'      => $category_id ?: null,
            'status'           => $status
        ]);

        setFlash('success', 'Article mis à jour avec succès.');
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
    <title>Modifier l'article - Administration</title>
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
            <h1 class="admin-title">Modifier l'article</h1>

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
                           value="<?= e($_POST['title'] ?? $article['title']) ?>">
                </div>

                <div class="form-group">
                    <label for="slug">Slug (URL)</label>
                    <input type="text" id="slug" name="slug"
                           value="<?= e($_POST['slug'] ?? $article['slug']) ?>">
                </div>

                <div class="form-group">
                    <label for="category_id">Catégorie</label>
                    <select id="category_id" name="category_id">
                        <option value="">-- Sélectionner --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"
                                <?= ($_POST['category_id'] ?? $article['category_id']) == $cat['id'] ? 'selected' : '' ?>>
                                <?= e($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="excerpt">Extrait / Chapô</label>
                    <textarea id="excerpt" name="excerpt" rows="3"><?= e($_POST['excerpt'] ?? $article['excerpt']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="content">Contenu *</label>
                    <textarea id="content" name="content" rows="15" required><?= e($_POST['content'] ?? $article['content']) ?></textarea>
                    <small>Vous pouvez utiliser du HTML (h2, h3, p, ul, img...)</small>
                </div>

                <div class="form-group">
                    <label for="image">Image principale</label>
                    <?php if ($article['image']): ?>
                        <div class="current-image">
                            <img src="/uploads/<?= e($article['image']) ?>" alt="">
                        </div>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                    <small>Laissez vide pour conserver l'image actuelle</small>
                </div>

                <div class="form-group">
                    <label for="image_alt">Texte alternatif de l'image (SEO)</label>
                    <input type="text" id="image_alt" name="image_alt"
                           value="<?= e($_POST['image_alt'] ?? $article['image_alt']) ?>">
                </div>

                <h3 class="form-section-title">SEO</h3>

                <div class="form-group">
                    <label for="meta_title">Meta Title</label>
                    <input type="text" id="meta_title" name="meta_title" maxlength="70"
                           value="<?= e($_POST['meta_title'] ?? $article['meta_title']) ?>">
                    <small>Max 70 caractères.</small>
                </div>

                <div class="form-group">
                    <label for="meta_description">Meta Description</label>
                    <textarea id="meta_description" name="meta_description" rows="2" maxlength="160"><?= e($_POST['meta_description'] ?? $article['meta_description']) ?></textarea>
                    <small>Max 160 caractères.</small>
                </div>

                <div class="form-group">
                    <label for="status">Statut</label>
                    <select id="status" name="status">
                        <option value="draft" <?= ($_POST['status'] ?? $article['status']) === 'draft' ? 'selected' : '' ?>>Brouillon</option>
                        <option value="published" <?= ($_POST['status'] ?? $article['status']) === 'published' ? 'selected' : '' ?>>Publié</option>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="/admin/articles/" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
