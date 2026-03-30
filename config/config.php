<?php

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}
if (!defined('TEMPLATE_PATH')) {
    define('TEMPLATE_PATH', ROOT_PATH . '/templates');
}
if (!defined('SITE_URL')) {
    define('SITE_URL', 'http://localhost:8080');
}

return [
    'site' => [
        'name' => 'Guerre en Iran',
        'tagline' => 'Comprendre le conflit, ses origines et ses conséquences',
        'url' => 'http://localhost:8080',
        'email' => 'contact@guerre-iran.info',
        'language' => 'fr',
        'charset' => 'UTF-8',
    ],

    'seo' => [
        'title_suffix' => ' | Guerre en Iran',
        'default_meta_title' => 'Guerre en Iran - Actualités et Analyses du Conflit',
        'default_meta_description' => 'Site d\'information sur la guerre en Iran : actualités, analyses géopolitiques, contexte historique et témoignages.',
        'default_meta_keywords' => 'Iran, guerre, conflit, géopolitique, actualités, analyses',
        'og_type' => 'website',
        'twitter_card' => 'summary_large_image',
    ],

    'pagination' => [
        'articles_per_page' => 9,
        'admin_per_page' => 15,
    ],

    'upload' => [
        'path' => ROOT_PATH . '/frontoffice/public/uploads/',
        'url' => '/uploads/',
        'max_size' => 5 * 1024 * 1024,
        'allowed_types' => ['image/jpeg', 'image/png', 'image/webp', 'image/gif'],
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'webp', 'gif'],
    ],

    'security' => [
        'session_name' => 'GUERRE_IRAN_SESSION',
        'csrf_token_name' => 'csrf_token',
        'password_min_length' => 6,
    ],

    'debug' => true,
];
