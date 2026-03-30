<?php

define('ROOT_PATH', dirname(dirname(__DIR__)));
define('FRONTOFFICE_PATH', dirname(__DIR__));
define('TEMPLATE_PATH', FRONTOFFICE_PATH . '/templates');
define('SITE_URL', 'http://localhost:8080');

require_once ROOT_PATH . '/config/config.php';
require_once ROOT_PATH . '/src/Database.php';
require_once ROOT_PATH . '/src/Router.php';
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

$articleModel = new Article();
$categoryModel = new Category();

$router = new Router();

$router->get('/', function() use ($articleModel, $categoryModel, $config) {
    $articles = $articleModel->getAllPublished(9);
    $categories = $categoryModel->getAllWithCount();

    $pageTitle = $config['seo']['default_meta_title'];
    $pageDescription = $config['seo']['default_meta_description'];

    require TEMPLATE_PATH . '/pages/home.php';
});

$router->get('/article/{slug}', function($slug) use ($articleModel, $categoryModel, $config) {
    $article = $articleModel->getBySlug($slug);

    if (!$article) {
        http_response_code(404);
        require TEMPLATE_PATH . '/pages/404.php';
        return;
    }

    $articleModel->incrementViews($article['id']);

    $categories = $categoryModel->getAllWithCount();
    $relatedArticles = $articleModel->getByCategory($article['category_slug'] ?? '');
    $relatedArticles = array_filter($relatedArticles, fn($a) => $a['id'] !== $article['id']);
    $relatedArticles = array_slice($relatedArticles, 0, 3);

    $pageTitle = $article['meta_title'] ?: $article['title'];
    $pageDescription = $article['meta_description'] ?: truncate(strip_tags($article['excerpt'] ?? ''), 160);

    require TEMPLATE_PATH . '/pages/article.php';
});

$router->get('/categorie/{slug}', function($slug) use ($articleModel, $categoryModel, $config) {
    $category = $categoryModel->getBySlug($slug);

    if (!$category) {
        http_response_code(404);
        require TEMPLATE_PATH . '/pages/404.php';
        return;
    }

    $articles = $articleModel->getByCategory($slug);
    $categories = $categoryModel->getAllWithCount();

    $pageTitle = $category['name'] . $config['seo']['title_suffix'];
    $pageDescription = $category['description'] ?: "Articles de la catégorie " . $category['name'];

    require TEMPLATE_PATH . '/pages/category.php';
});

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
