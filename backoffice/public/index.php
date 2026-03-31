<?php

define('ROOT_PATH', dirname(dirname(__DIR__)));
define('BACKOFFICE_PATH', dirname(__DIR__));

require_once ROOT_PATH . '/config/config.php';
require_once ROOT_PATH . '/src/Database.php';
require_once ROOT_PATH . '/src/Request.php';
require_once ROOT_PATH . '/src/Router.php';
require_once ROOT_PATH . '/src/Container.php';
require_once ROOT_PATH . '/src/helpers.php';
require_once ROOT_PATH . '/src/Models/Article.php';
require_once ROOT_PATH . '/src/Models/Category.php';
require_once ROOT_PATH . '/src/Models/User.php';

session_start();
$config = require ROOT_PATH . '/config/config.php';

if ($config['debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Initialiser le Container avec les services et singletons
$container = new Container();

$container->singleton('articleModel', fn() => new Article());
$container->singleton('categoryModel', fn() => new Category());
$container->singleton('userModel', fn() => new User());

$container->set('config', fn() => $config);

$request = new Request();

$router = new Router();


$router->match(['GET', 'POST'], '/admin/login', function() use ($container, $request) {
    if (isLoggedIn()) {
        redirect('/admin');
    }

    $error = '';
    $oldUsername = '';

    if ($request->isPost()) {
        $username = trim($request->getInput('username', ''));
        $password = $request->getInput('password', '');
        $oldUsername = $username;

        if (empty($username) || empty($password)) {
            $error = 'Veuillez remplir tous les champs.';
        } else {
            $userModel = $container->get('userModel');
            $user = $userModel->authenticate($username, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                redirect('/admin');
            } else {
                $error = 'Identifiants incorrects.';
            }
        }
    }

    require BACKOFFICE_PATH . '/views/login.php';
});


$router->get('/admin/logout', function() {
    session_destroy();
    redirect('/admin/login');
});



$router->get('/admin', function() use ($container) {
    requireAuth();

    $articleModel = $container->get('articleModel');
    $categoryModel = $container->get('categoryModel');
    $config = $container->get('config');

    $totalArticles = $articleModel->countPublished();
    $categories = $categoryModel->getAll();
    $recentArticles = $articleModel->getAllPublished(5);
    $flash = getFlash();
    $username = $_SESSION['username'] ?? '';

    require BACKOFFICE_PATH . '/views/dashboard.php';
});


$router->get('/admin/articles', function() use ($container) {
    requireAuth();

    $articleModel = $container->get('articleModel');
    $articles = $articleModel->getAll();
    $flash = getFlash();
    require BACKOFFICE_PATH . '/views/articles/index.php';
});


$router->get('/admin/articles/create', function() use ($container) {
    requireAuth();

    $categoryModel = $container->get('categoryModel');
    $categories = $categoryModel->getAll();
    $article = null;
    $errors = [];

    require BACKOFFICE_PATH . '/views/articles/form.php';
});

/**
 * ARTICLES - Créer (traitement du formulaire)
 */
$router->post('/admin/articles/create', function() use ($container, $request) {
    requireAuth();

    $articleModel = $container->get('articleModel');
    $categoryModel = $container->get('categoryModel');

    $errors = [];

    $title = trim($request->getInput('title', ''));
    $content = $request->getInput('content', '');
    $excerpt = $request->getInput('excerpt', '');
    $slug = trim($request->getInput('slug', ''));
    $category_id = $request->getInput('category_id', null, 'int');
    $meta_title = $request->getInput('meta_title', '');
    $meta_description = $request->getInput('meta_description', '');
    $status = $request->getInput('status', 'draft');
    $image_alt = $request->getInput('image_alt', '');

    if (empty($title)) {
        $errors[] = 'Le titre est requis.';
    }
    if (empty($content)) {
        $errors[] = 'Le contenu est requis.';
    }
    if (empty($category_id)) {
        $errors[] = 'La catégorie est requise.';
    } elseif (!$categoryModel->getById((int) $category_id)) {
        $errors[] = 'La catégorie sélectionnée est invalide.';
    }

    $finalSlug = $slug ?: slugify($title);
    if ($finalSlug === '') {
        $errors[] = 'Le slug généré est invalide. Veuillez renseigner un slug.';
    } elseif ($articleModel->slugExists($finalSlug)) {
        $errors[] = 'Ce slug existe déjà. Veuillez en choisir un autre.';
    }

    $image = null;
    if (!empty($request->getFile('image')['name'])) {
        $filename = $request->validateImage('image');
        if ($filename) {
            $destination = ROOT_PATH . '/frontoffice/public/uploads/' . $filename;
            if ($request->moveUpload('image', $destination)) {
                $image = $filename;
            } else {
                $errors[] = 'Erreur lors de l\'upload de l\'image.';
            }
        } else {
            $errors[] = 'Format d\'image non autorisé (JPG, PNG, WebP).';
        }
    }

    $article = [
        'title' => $title,
        'slug' => $finalSlug,
        'excerpt' => $excerpt,
        'content' => $content,
        'image' => $image,
        'image_alt' => $image_alt,
        'meta_title' => $meta_title,
        'meta_description' => $meta_description,
        'category_id' => $category_id,
        'status' => $status
    ];

    if (!empty($errors)) {
        $categories = $categoryModel->getAll();
        require BACKOFFICE_PATH . '/views/articles/form.php';
        return;
    }

    $articleModel->create([
        'title' => $title,
        'slug' => $finalSlug,
        'excerpt' => $excerpt,
        'content' => $content,
        'image' => $image,
        'image_alt' => $image_alt,
        'meta_title' => $meta_title,
        'meta_description' => $meta_description,
        'category_id' => (int) $category_id,
        'author_id' => (int) ($_SESSION['user_id'] ?? 1),
        'status' => $status
    ]);

    setFlash('success', 'Article créé avec succès.');
    redirect('/admin/articles');
});

/**
 * ARTICLES - Éditer (affichage du formulaire)
 */
$router->get('/admin/articles/{id}/edit', function($id) use ($container) {
    requireAuth();

    $articleModel = $container->get('articleModel');
    $categoryModel = $container->get('categoryModel');
    $article = $articleModel->getById((int) $id);

    if (!$article) {
        http_response_code(404);
        echo '404 - Article non trouvé';
        return;
    }

    $categories = $categoryModel->getAll();
    $errors = [];

    require BACKOFFICE_PATH . '/views/articles/form.php';
});

/**
 * ARTICLES - Éditer (traitement du formulaire)
 */
$router->post('/admin/articles/{id}/edit', function($id) use ($container, $request) {
    requireAuth();

    $articleModel = $container->get('articleModel');
    $categoryModel = $container->get('categoryModel');
    $article = $articleModel->getById((int) $id);

    if (!$article) {
        http_response_code(404);
        echo '404 - Article non trouvé';
        return;
    }

    $errors = [];

    $title = trim($request->getInput('title', ''));
    $content = $request->getInput('content', '');
    $excerpt = $request->getInput('excerpt', '');
    $slug = trim($request->getInput('slug', ''));
    $category_id = $request->getInput('category_id', null, 'int');
    $meta_title = $request->getInput('meta_title', '');
    $meta_description = $request->getInput('meta_description', '');
    $status = $request->getInput('status', 'draft');
    $image_alt = $request->getInput('image_alt', '');

    if (empty($title)) {
        $errors[] = 'Le titre est requis.';
    }
    if (empty($content)) {
        $errors[] = 'Le contenu est requis.';
    }
    if (empty($category_id)) {
        $errors[] = 'La catégorie est requise.';
    } elseif (!$categoryModel->getById((int) $category_id)) {
        $errors[] = 'La catégorie sélectionnée est invalide.';
    }

    $finalSlug = $slug ?: slugify($title);
    if ($finalSlug === '') {
        $errors[] = 'Le slug généré est invalide. Veuillez renseigner un slug.';
    } elseif ($articleModel->slugExists($finalSlug, (int) $id)) {
        $errors[] = 'Ce slug existe déjà. Veuillez en choisir un autre.';
    }

    $image = null;
    if (!empty($request->getFile('image')['name'])) {
        $filename = $request->validateImage('image');
        if ($filename) {
            $destination = ROOT_PATH . '/frontoffice/public/uploads/' . $filename;
            if ($request->moveUpload('image', $destination)) {
                $image = $filename;
                if ($article['image']) {
                    $oldPath = ROOT_PATH . '/frontoffice/public/uploads/' . $article['image'];
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }
            } else {
                $errors[] = 'Erreur lors de l\'upload de l\'image.';
            }
        } else {
            $errors[] = 'Format d\'image non autorisé (JPG, PNG, WebP).';
        }
    }

    if (empty($errors)) {
        $articleModel->update((int) $id, [
            'title'            => $title,
            'slug'             => $finalSlug,
            'excerpt'          => $excerpt,
            'content'          => $content,
            'image'            => $image ?: $article['image'],
            'image_alt'        => $image_alt,
            'meta_title'       => $meta_title,
            'meta_description' => $meta_description,
            'category_id'      => $category_id,
            'status'           => $status
        ]);

        setFlash('success', 'Article mis à jour avec succès.');
        redirect('/admin/articles');
    }

    $categories = $categoryModel->getAll();
    require BACKOFFICE_PATH . '/views/articles/form.php';
});

/**
 * ARTICLES - Supprimer
 */
$router->post('/admin/articles/{id}/delete', function($id) use ($container) {
    requireAuth();

    $articleModel = $container->get('articleModel');
    $article = $articleModel->getById((int) $id);

    if (!$article) {
        http_response_code(404);
        echo '404 - Article non trouvé';
        return;
    }

    if ($article['image']) {
        $imagePath = ROOT_PATH . '/frontoffice/public/uploads/' . $article['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    $articleModel->delete((int) $id);

    setFlash('success', 'Article supprimé avec succès.');
    redirect('/admin/articles');
});

/**
 * CATEGORIES - Liste
 */
$router->get('/admin/categories', function() use ($container) {
    requireAuth();

    $categoryModel = $container->get('categoryModel');
    $categories = $categoryModel->getAllWithCount();
    $flash = getFlash();

    require BACKOFFICE_PATH . '/views/categories/index.php';
});

/**
 * CATEGORIES - Créer (affichage)
 */
$router->get('/admin/categories/create', function() {
    requireAuth();

    $category = null;
    $errors = [];

    require BACKOFFICE_PATH . '/views/categories/form.php';
});

/**
 * CATEGORIES - Créer (traitement)
 */
$router->post('/admin/categories/create', function() use ($container, $request) {
    requireAuth();

    $categoryModel = $container->get('categoryModel');

    $name = trim($request->getInput('name', ''));
    $slug = trim($request->getInput('slug', ''));
    $description = trim($request->getInput('description', ''));

    $category = [
        'name' => $name,
        'slug' => $slug,
        'description' => $description
    ];

    $errors = [];
    if ($name === '') {
        $errors[] = 'Le nom de la catégorie est requis.';
    }

    $finalSlug = $slug ?: slugify($name);
    if ($finalSlug === '') {
        $errors[] = 'Le slug généré est invalide. Veuillez renseigner un slug.';
    }

    if (empty($errors)) {
        $existing = $categoryModel->getBySlug($finalSlug);
        if ($existing) {
            $errors[] = 'Ce slug existe déjà. Veuillez en choisir un autre.';
        }
    }

    if (!empty($errors)) {
        require BACKOFFICE_PATH . '/views/categories/form.php';
        return;
    }

    $categoryModel->create([
        'name' => $name,
        'slug' => $finalSlug,
        'description' => $description
    ]);

    setFlash('success', 'Catégorie créée avec succès.');
    redirect('/admin/categories');
});

/**
 * CATEGORIES - Éditer (affichage)
 */
$router->get('/admin/categories/{id}/edit', function($id) use ($container) {
    requireAuth();

    $categoryModel = $container->get('categoryModel');
    $category = $categoryModel->getById((int) $id);

    if (!$category) {
        http_response_code(404);
        echo '404 - Catégorie non trouvée';
        return;
    }

    $errors = [];

    require BACKOFFICE_PATH . '/views/categories/form.php';
});

/**
 * CATEGORIES - Éditer (traitement)
 */
$router->post('/admin/categories/{id}/edit', function($id) use ($container, $request) {
    requireAuth();

    $categoryModel = $container->get('categoryModel');
    $category = $categoryModel->getById((int) $id);

    if (!$category) {
        http_response_code(404);
        echo '404 - Catégorie non trouvée';
        return;
    }

    $name = trim($request->getInput('name', ''));
    $slug = trim($request->getInput('slug', ''));
    $description = trim($request->getInput('description', ''));

    $errors = [];
    if ($name === '') {
        $errors[] = 'Le nom de la catégorie est requis.';
    }

    $finalSlug = $slug ?: slugify($name);
    if ($finalSlug === '') {
        $errors[] = 'Le slug généré est invalide. Veuillez renseigner un slug.';
    }

    if (empty($errors)) {
        $existing = $categoryModel->getBySlug($finalSlug);
        if ($existing && (int) $existing['id'] !== (int) $id) {
            $errors[] = 'Ce slug existe déjà. Veuillez en choisir un autre.';
        }
    }

    $category = [
        'id' => (int) $id,
        'name' => $name,
        'slug' => $slug,
        'description' => $description
    ];

    if (!empty($errors)) {
        require BACKOFFICE_PATH . '/views/categories/form.php';
        return;
    }

    $categoryModel->update((int) $id, [
        'name' => $name,
        'slug' => $finalSlug,
        'description' => $description
    ]);

    setFlash('success', 'Catégorie mise à jour avec succès.');
    redirect('/admin/categories');
});

/**
 * CATEGORIES - Supprimer
 */
$router->post('/admin/categories/{id}/delete', function($id) use ($container) {
    requireAuth();

    $categoryModel = $container->get('categoryModel');
    $category = $categoryModel->getById((int) $id);

    if (!$category) {
        http_response_code(404);
        echo '404 - Catégorie non trouvée';
        return;
    }

    $articleCount = $categoryModel->countArticles((int) $id);

    if ($articleCount > 0) {
        setFlash('error', 'Impossible de supprimer cette catégorie car des articles y sont encore rattachés.');
        redirect('/admin/categories');
    }

    $categoryModel->delete((int) $id);

    setFlash('success', 'Catégorie supprimée avec succès.');

    redirect('/admin/categories');
});

/**
 * 404 personalisée
 */
$notFoundCallback = function($request) {
    http_response_code(404);
    require BACKOFFICE_PATH . '/views/404.php';
};

// Dispatcher la requête
$router->dispatch($request, $notFoundCallback);
