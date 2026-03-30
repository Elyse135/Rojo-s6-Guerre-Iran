<?php

define('ROOT_PATH', dirname(dirname(dirname(__DIR__))));

require_once ROOT_PATH . '/config/config.php';
require_once ROOT_PATH . '/src/Database.php';
require_once ROOT_PATH . '/src/helpers.php';
require_once ROOT_PATH . '/src/Models/Article.php';

session_start();
requireAuth();

$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    redirect('/admin/articles/');
}

$articleModel = new Article();
$article = $articleModel->getById($id);

if (!$article) {
    setFlash('error', 'Article introuvable.');
    redirect('/admin/articles/');
}

if ($article['image'] && file_exists(ROOT_PATH . '/frontoffice/public/uploads/' . $article['image'])) {
    unlink(ROOT_PATH . '/frontoffice/public/uploads/' . $article['image']);
}

$articleModel->delete($id);

setFlash('success', 'Article supprimé avec succès.');
redirect('/admin/articles/');
