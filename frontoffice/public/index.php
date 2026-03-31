<?php

define('ROOT_PATH', dirname(dirname(__DIR__)));
define('FRONTOFFICE_PATH', dirname(__DIR__));
define('VIEW_PATH', FRONTOFFICE_PATH . '/views');
define('SITE_URL', 'http://localhost:8080');

require_once ROOT_PATH . '/config/config.php';
require_once ROOT_PATH . '/src/Database.php';
require_once ROOT_PATH . '/src/Request.php';
require_once ROOT_PATH . '/src/Router.php';
require_once ROOT_PATH . '/src/Container.php';
require_once ROOT_PATH . '/src/helpers.php';
require_once ROOT_PATH . '/src/Models/Article.php';
require_once ROOT_PATH . '/src/Models/Category.php';

session_start();
$config = require ROOT_PATH . '/config/config.php';
if ($config['debug']) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Initialiser le Container avec les services
$container = new Container();
$container->singleton('articleModel', fn() => new Article());
$container->singleton('categoryModel', fn() => new Category());
$container->set('config', fn() => $config);

// Créer la requête et le routeur
$request = new Request();
$router = new Router();

$router->get('/', function() use ($container, $config, $request) {
    $articleModel = $container->get('articleModel');
    $categoryModel = $container->get('categoryModel');
    
    $articles = $articleModel->getAllPublished(9);
    $categories = $categoryModel->getAllWithCount();

    $pageTitle = $config['seo']['default_meta_title'];
    $pageDescription = $config['seo']['default_meta_description'];
    $currentPath = $request->getUri();
    $canonicalUrl = SITE_URL . $currentPath;

    require VIEW_PATH . '/pages/home.php';
});

$router->get('/articles', function() use ($container, $config, $request) {
    $articleModel = $container->get('articleModel');
    $categoryModel = $container->get('categoryModel');
    
    $articles = $articleModel->getAllPublished(50);
    $categories = $categoryModel->getAllWithCount();

    $pageTitle = 'Tous les articles';
    $pageDescription = 'Retrouvez tous nos articles sur le conflit en Iran.';
    $currentPath = $request->getUri();
    $canonicalUrl = SITE_URL . $currentPath;

    require VIEW_PATH . '/pages/articles.php';
});

$router->get('/article/{slug}', function($slug) use ($container, $config, $request) {
    $articleModel = $container->get('articleModel');
    $categoryModel = $container->get('categoryModel');
    
    $article = $articleModel->getBySlug($slug);

    if (!$article) {
        http_response_code(404);
        $currentPath = $request->getUri();
        $canonicalUrl = SITE_URL . $currentPath;
        require VIEW_PATH . '/pages/404.php';
        return;
    }

    $categories = $categoryModel->getAllWithCount();
    $relatedArticles = $articleModel->getByCategory($article['category_slug'] ?? '');
    $relatedArticles = array_filter($relatedArticles, fn($a) => $a['id'] !== $article['id']);
    $relatedArticles = array_slice($relatedArticles, 0, 3);

    $pageTitle = $article['meta_title'] ?: $article['title'];
    $pageDescription = $article['meta_description'] ?: truncate(strip_tags($article['excerpt'] ?? ''), 160);
    $currentPath = $request->getUri();
    $canonicalUrl = SITE_URL . $currentPath;

    require VIEW_PATH . '/pages/article.php';
});

$router->get('/categorie/{slug}', function($slug) use ($container, $config, $request) {
    $categoryModel = $container->get('categoryModel');
    $articleModel = $container->get('articleModel');
    
    $category = $categoryModel->getBySlug($slug);

    if (!$category) {
        http_response_code(404);
        $currentPath = $request->getUri();
        $canonicalUrl = SITE_URL . $currentPath;
        require VIEW_PATH . '/pages/404.php';
        return;
    }

    $articles = $articleModel->getByCategory($slug);
    $categories = $categoryModel->getAllWithCount();

    $pageTitle = $category['name'] . $config['seo']['title_suffix'];
    $pageDescription = $category['description'] ?: "Articles de la catégorie " . $category['name'];
    $currentPath = $request->getUri();
    $canonicalUrl = SITE_URL . $currentPath;

    require VIEW_PATH . '/pages/category.php';
});

$notFoundCallback = function(Request $request) {
    http_response_code(404);
    $currentPath = $request->getUri();
    $canonicalUrl = SITE_URL . $currentPath;
    require VIEW_PATH . '/pages/404.php';
};

$router->dispatch($request, $notFoundCallback);
