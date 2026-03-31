<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	
	<meta name="description" content="Erreur 404. La page demandée n'existe pas ou a été supprimée.">
	<title>404 - Page non trouvée</title>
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
		<div class="container" style="text-align: center; padding: 3rem 0;">
			<h1 style="font-size: 4rem; margin: 0;">404</h1>
			<p style="font-size: 1.5rem; color: var(--color-text);">Page non trouvee</p>
			<a href="/admin/" class="btn btn-primary" style="margin-top: 2rem;">Retour au dashboard</a>
		</div>
	</main>
</body>
</html>
