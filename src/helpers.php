<?php

function slugify(string $text): string
{
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    return strtolower($text);
}

function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function requireAuth(): void
{
    if (!isLoggedIn()) {
        redirect('/admin/login');
    }
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function truncate(string $text, int $length = 150): string
{
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

function formatDate(?string $date): string
{
    if (!$date) return '';
    $timestamp = strtotime($date);
    $months = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin',
               'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    return date('j', $timestamp) . ' ' . $months[date('n', $timestamp) - 1] . ' ' . date('Y', $timestamp);
}

function assetUrl(string $path): string
{
    if ($path === '') {
        return $path;
    }

    if ($path[0] !== '/') {
        $path = '/' . $path;
    }

    $isAdminAsset = str_starts_with($path, '/admin/');
    $publicRoot = $isAdminAsset
        ? ROOT_PATH . '/backoffice/public'
        : ROOT_PATH . '/frontoffice/public';

    $relativePath = $isAdminAsset
        ? substr($path, strlen('/admin'))
        : $path;

    $filePath = $publicRoot . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

    if (!is_file($filePath)) {
        return $path;
    }

    $version = filemtime($filePath) ?: time();
    $separator = str_contains($path, '?') ? '&' : '?';

    return $path . $separator . 'v=' . $version;
}

function responsiveImageSrcset(string $path, array $widths = [480, 800, 1200]): string
{
    if ($path === '') {
        return '';
    }

    if ($path[0] !== '/') {
        $path = '/' . $path;
    }

    $publicRoot = ROOT_PATH . '/frontoffice/public';
    $filePath = $publicRoot . str_replace('/', DIRECTORY_SEPARATOR, $path);

    if (!is_file($filePath)) {
        return '';
    }

    $pathInfo = pathinfo($filePath);
    $urlInfo = pathinfo($path);

    $ext = $pathInfo['extension'] ?? '';
    if ($ext === '') {
        return '';
    }

    $filename = $pathInfo['filename'] ?? '';
    $dir = $pathInfo['dirname'] ?? '';

    $urlDir = $urlInfo['dirname'] ?? '';
    $urlDir = $urlDir === '/' ? '' : $urlDir;

    $srcset = [];
    foreach ($widths as $width) {
        $variantPath = $dir . DIRECTORY_SEPARATOR . $filename . '-w' . $width . '.' . $ext;
        if (is_file($variantPath)) {
            $variantUrl = ($urlDir ? $urlDir : '') . '/' . ($urlInfo['filename'] ?? $filename) . '-w' . $width . '.' . $ext;
            $srcset[] = assetUrl($variantUrl) . ' ' . $width . 'w';
        }
    }

    return implode(', ', $srcset);
}

function responsiveImageSrcsetWithExt(string $path, string $extension, array $widths = [480, 800, 1200]): string
{
    if ($path === '') {
        return '';
    }

    if ($path[0] !== '/') {
        $path = '/' . $path;
    }

    $publicRoot = ROOT_PATH . '/frontoffice/public';
    $filePath = $publicRoot . str_replace('/', DIRECTORY_SEPARATOR, $path);

    if (!is_file($filePath)) {
        return '';
    }

    $pathInfo = pathinfo($filePath);
    $urlInfo = pathinfo($path);

    $filename = $pathInfo['filename'] ?? '';
    $dir = $pathInfo['dirname'] ?? '';

    $urlDir = $urlInfo['dirname'] ?? '';
    $urlDir = $urlDir === '/' ? '' : $urlDir;

    $srcset = [];
    foreach ($widths as $width) {
        $variantPath = $dir . DIRECTORY_SEPARATOR . $filename . '-w' . $width . '.' . ltrim($extension, '.');
        if (is_file($variantPath)) {
            $variantUrl = ($urlDir ? $urlDir : '') . '/' . ($urlInfo['filename'] ?? $filename) . '-w' . $width . '.' . ltrim($extension, '.');
            $srcset[] = assetUrl($variantUrl) . ' ' . $width . 'w';
        }
    }

    return implode(', ', $srcset);
}

function responsiveImageFallback(string $path, int $width): string
{
    if ($path === '') {
        return $path;
    }

    if ($path[0] !== '/') {
        $path = '/' . $path;
    }

    $publicRoot = ROOT_PATH . '/frontoffice/public';
    $filePath = $publicRoot . str_replace('/', DIRECTORY_SEPARATOR, $path);

    if (!is_file($filePath)) {
        return $path;
    }

    $pathInfo = pathinfo($filePath);
    $urlInfo = pathinfo($path);

    $ext = $pathInfo['extension'] ?? '';
    if ($ext === '') {
        return $path;
    }

    $filename = $pathInfo['filename'] ?? '';
    $dir = $pathInfo['dirname'] ?? '';
    $variantPath = $dir . DIRECTORY_SEPARATOR . $filename . '-w' . $width . '.' . $ext;

    if (!is_file($variantPath)) {
        return $path;
    }

    $urlDir = $urlInfo['dirname'] ?? '';
    $urlDir = $urlDir === '/' ? '' : $urlDir;
    $variantUrl = ($urlDir ? $urlDir : '') . '/' . ($urlInfo['filename'] ?? $filename) . '-w' . $width . '.' . $ext;

    return $variantUrl;
}

function responsiveImageFallbackWithExt(string $path, int $width, string $extension): string
{
    if ($path === '') {
        return $path;
    }

    if ($path[0] !== '/') {
        $path = '/' . $path;
    }

    $publicRoot = ROOT_PATH . '/frontoffice/public';
    $filePath = $publicRoot . str_replace('/', DIRECTORY_SEPARATOR, $path);

    if (!is_file($filePath)) {
        return $path;
    }

    $pathInfo = pathinfo($filePath);
    $urlInfo = pathinfo($path);

    $filename = $pathInfo['filename'] ?? '';
    $dir = $pathInfo['dirname'] ?? '';
    $ext = ltrim($extension, '.');

    $variantPath = $dir . DIRECTORY_SEPARATOR . $filename . '-w' . $width . '.' . $ext;
    if (!is_file($variantPath)) {
        return $path;
    }

    $urlDir = $urlInfo['dirname'] ?? '';
    $urlDir = $urlDir === '/' ? '' : $urlDir;
    $variantUrl = ($urlDir ? $urlDir : '') . '/' . ($urlInfo['filename'] ?? $filename) . '-w' . $width . '.' . $ext;

    return $variantUrl;
}
