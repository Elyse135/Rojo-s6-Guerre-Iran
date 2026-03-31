<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	
	<meta name="description" content="<?= $article ? 'Modification' : 'Création' ?> d'article. Gérez le titre, le contenu, l'image et les métadonnées SEO.">
	<title><?= $article ? 'Éditer' : 'Créer' ?> un article - Administration</title>
	<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
	<link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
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
			<h1 class="admin-title"><?= $article ? 'Editer' : 'Creer' ?> un article</h1>

			<?php if (!empty($errors)): ?>
				<div class="flash flash-error">
					<ul>
						<?php foreach ($errors as $error): ?>
							<li><?= e($error) ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<form method="POST" enctype="multipart/form-data" class="admin-form">
				<div class="form-group">
					<label for="title">Titre *</label>
					<input type="text" id="title" name="title" required
						   value="<?= e($article['title'] ?? '') ?>">
				</div>

				<div class="form-group">
					<label for="slug">Slug (URL)</label>
					<input type="text" id="slug" name="slug"
						   value="<?= e($article['slug'] ?? '') ?>">
				</div>

				<div class="form-group">
					<label for="category_id">Categorie *</label>
					<select id="category_id" name="category_id" required>
						<option value="" disabled <?= empty($article['category_id']) ? 'selected' : '' ?>>-- Selectionner --</option>
						<?php foreach ($categories as $cat): ?>
							<option value="<?= $cat['id'] ?>"
								<?= ($article['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
								<?= e($cat['name']) ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="form-group">
					<label for="excerpt">Extrait / Chapo</label>
					<textarea id="excerpt" name="excerpt" rows="3"><?= e($article['excerpt'] ?? '') ?></textarea>
				</div>

				<div class="form-group">
					<label for="content">Contenu *</label>
					<textarea id="content" name="content" rows="15"><?= e($article['content'] ?? '') ?></textarea>
					<small>Vous pouvez utiliser du HTML (h2, h3, p, ul, img...)</small>
				</div>

				<div class="form-group">
					<label for="image">Image principale</label>
					<input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
					<?php if (!empty($article['image'])): ?>
						<small>Image actuelle : <?= e($article['image']) ?></small>
					<?php endif; ?>
				</div>

				<div class="form-group">
					<label for="image_alt">Texte alternatif de l'image (SEO)</label>
					<input type="text" id="image_alt" name="image_alt"
						   value="<?= e($article['image_alt'] ?? '') ?>">
				</div>

				<div class="form-group">
					<label for="meta_title">Meta Title</label>
					<input type="text" id="meta_title" name="meta_title" maxlength="70"
						   value="<?= e($article['meta_title'] ?? '') ?>">
					<small>Max 70 caracteres. Laissez vide pour utiliser le titre.</small>
				</div>

				<div class="form-group">
					<label for="meta_description">Meta Description</label>
					<textarea id="meta_description" name="meta_description" rows="2" maxlength="160"><?= e($article['meta_description'] ?? '') ?></textarea>
					<small>Max 160 caracteres.</small>
				</div>

				<div class="form-group">
					<label for="status">Statut</label>
					<select id="status" name="status">
						<option value="draft" <?= ($article['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Brouillon</option>
						<option value="published" <?= ($article['status'] ?? '') === 'published' ? 'selected' : '' ?>>Publie</option>
					</select>
				</div>

				<div class="form-actions">
					<button type="submit" class="btn btn-primary"><?= $article ? 'Mettre a jour' : 'Creer' ?> l'article</button>
					<a href="/admin/articles/" class="btn btn-secondary">Annuler</a>
				</div>
			</form>
		</div>
	</main>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.6/tinymce.min.js" referrerpolicy="no-referrer" defer></script>
	<script src="<?= e(assetUrl('/admin/static/js/article-form.js')) ?>" defer></script>
</body>
</html>
