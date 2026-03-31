<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="Tableau de bord d'administration du site. Gestion des articles, catégories et contenus.">
	<title>Dashboard - Administration</title>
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
				<h1 class="admin-title">Dashboard - <?= e($username ?? '') ?></h1>
				<a href="/admin/articles/create" class="btn btn-primary">+ Nouvel article</a>
			</div>

			<?php if ($flash): ?>
				<div class="flash flash-<?= $flash['type'] ?>"><?= e($flash['message']) ?></div>
			<?php endif; ?>

			<div class="quick-actions">
				<a href="/admin/categories/create" class="btn btn-secondary">+ Nouvelle categorie</a>
			</div>

			<table class="admin-table" style="margin-bottom: 2rem;">
				<thead>
					<tr>
						<th>Indicateur</th>
						<th>Valeur</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>Articles publies</td>
						<td><?= $totalArticles ?></td>
					</tr>
					<tr>
						<td>Categories</td>
						<td><?= count($categories) ?></td>
					</tr>
				</tbody>
			</table>

			<h2 class="section-title">Articles recents</h2>
			<table class="admin-table">
				<thead>
					<tr>
						<th>Titre</th>
						<th>Categorie</th>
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
