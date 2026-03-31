<?php

$uploadsDir = __DIR__ . '/../frontoffice/public/uploads';
$variantWidths = [360, 485, 536, 670, 840, 1200, 1600];

if (!is_dir($uploadsDir)) {
    fwrite(STDERR, "Uploads directory not found: $uploadsDir\n");
    exit(1);
}

$files = glob($uploadsDir . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE) ?: [];

foreach ($files as $filePath) {
    if (preg_match('/-w\d+\.(jpg|jpeg|png|webp)$/i', $filePath)) {
        continue;
    }

    $imageInfo = getimagesize($filePath);
    if (!$imageInfo) {
        continue;
    }

    [$sourceWidth, $sourceHeight] = $imageInfo;
    $mime = $imageInfo['mime'] ?? '';

    $sourceImage = match ($mime) {
        'image/jpeg' => imagecreatefromjpeg($filePath),
        'image/png'  => imagecreatefrompng($filePath),
        'image/webp' => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($filePath) : false,
        default => false
    };

    if (!$sourceImage) {
        continue;
    }

    $saveResized = function(int $w, int $h, string $dest, string $targetMime) use ($sourceImage, $sourceWidth, $sourceHeight): bool {
        $targetImage = imagecreatetruecolor($w, $h);
        if (!$targetImage) {
            return false;
        }

        if (in_array($targetMime, ['image/png', 'image/webp'], true)) {
            imagealphablending($targetImage, false);
            imagesavealpha($targetImage, true);
            $transparent = imagecolorallocatealpha($targetImage, 0, 0, 0, 127);
            imagefilledrectangle($targetImage, 0, 0, $w, $h, $transparent);
        }

        imagecopyresampled(
            $targetImage,
            $sourceImage,
            0,
            0,
            0,
            0,
            $w,
            $h,
            $sourceWidth,
            $sourceHeight
        );

        $saved = match ($targetMime) {
            'image/jpeg' => imagejpeg($targetImage, $dest, 78),
            'image/png'  => imagepng($targetImage, $dest, 7),
            'image/webp' => function_exists('imagewebp') ? imagewebp($targetImage, $dest, 58) : false,
            default => false
        };

        imagedestroy($targetImage);

        return (bool) $saved;
    };

    foreach ($variantWidths as $width) {
        if ($sourceWidth <= $width) {
            continue;
        }
        $ratio = $width / $sourceWidth;
        $w = $width;
        $h = max(1, (int) round($sourceHeight * $ratio));
        $variantPath = appendWidthSuffix($filePath, $width);
        $saveResized($w, $h, $variantPath, $mime);
    }

    if ($mime !== 'image/webp' && function_exists('imagewebp')) {
        $webpPath = changeExtension($filePath, 'webp');
        if (!is_file($webpPath)) {
            $saveResized($sourceWidth, $sourceHeight, $webpPath, 'image/webp');
        }

        foreach ($variantWidths as $width) {
            if ($sourceWidth <= $width) {
                continue;
            }
            $ratio = $width / $sourceWidth;
            $w = $width;
            $h = max(1, (int) round($sourceHeight * $ratio));
            $variantPath = appendWidthSuffix($webpPath, $width);
            $saveResized($w, $h, $variantPath, 'image/webp');
        }
    }

    imagedestroy($sourceImage);
}

function appendWidthSuffix(string $path, int $width): string
{
    $info = pathinfo($path);
    $dir = $info['dirname'] ?? '';
    $filename = $info['filename'] ?? '';
    $ext = $info['extension'] ?? '';

    $name = $filename . '-w' . $width . ($ext !== '' ? '.' . $ext : '');

    if ($dir === '' || $dir === '.') {
        return $name;
    }

    return $dir . DIRECTORY_SEPARATOR . $name;
}

function changeExtension(string $path, string $newExtension): string
{
    $info = pathinfo($path);
    $dir = $info['dirname'] ?? '';
    $filename = $info['filename'] ?? '';

    $name = $filename . '.' . ltrim($newExtension, '.');

    if ($dir === '' || $dir === '.') {
        return $name;
    }

    return $dir . DIRECTORY_SEPARATOR . $name;
}
