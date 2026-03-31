<?php

class Request
{
    private array $get;
    private array $post;
    private array $files;
    private array $server;
    private string $method;
    private string $uri;

    public function __construct()
    {
        $this->get = $_GET;
        $this->post = $_POST;
        $this->files = $_FILES;
        $this->server = $_SERVER;
        $this->method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $this->uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    }

    /**
     * Récupère la méthode HTTP
     */
    public function getMethod(): string
    {
        return $this->method;
    }

    /**
     * Récupère l'URI
     */
    public function getUri(): string
    {
        return rtrim($this->uri, '/') ?: '/';
    }

    /**
     * Vérifie si c'est une requête POST
     */
    public function isPost(): bool
    {
        return $this->method === 'POST';
    }

    /**
     * Vérifie si c'est une requête GET
     */
    public function isGet(): bool
    {
        return $this->method === 'GET';
    }

    /**
     * Récupère une valeur GET avec validation optionnelle
     */
    public function getQuery(string $key, mixed $default = null, ?string $type = null): mixed
    {
        $value = $this->get[$key] ?? $default;
        return $this->validateValue($value, $type);
    }

    /**
     * Récupère une valeur POST avec validation optionnelle
     */
    public function getInput(string $key, mixed $default = null, ?string $type = null): mixed
    {
        $value = $this->post[$key] ?? $default;
        return $this->validateValue($value, $type);
    }

    /**
     * Récupère toutes les données POST
     */
    public function all(): array
    {
        return $this->post;
    }

    /**
     * Récupère certaines clés POST seulement
     */
    public function only(array $keys): array
    {
        return array_intersect_key($this->post, array_flip($keys));
    }

    /**
     * Vérifie si une clé POST existe
     */
    public function has(string $key): bool
    {
        return isset($this->post[$key]) && !empty($this->post[$key]);
    }

    /**
     * Récupère un fichier
     */
    public function getFile(string $key): ?array
    {
        return $this->files[$key] ?? null;
    }

    /**
     * Récupère tous les fichiers
     */
    public function getFiles(): array
    {
        return $this->files;
    }

    /**
     * Valide un fichier image
     */
    public function validateImage(string $key, array $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'], int $maxSize = 5242880): ?string
    {
        if (empty($this->files[$key]['name'])) {
            return null;
        }

        $file = $this->files[$key];

        // Vérifier le MIME type à partir du fichier temporaire
        $detectedMime = mime_content_type($file['tmp_name']) ?: ($file['type'] ?? '');
        if (!in_array($detectedMime, $allowedMimes, true)) {
            return null;
        }

        // Vérifier la taille (5MB par défaut)
        if ($file['size'] > $maxSize) {
            return null;
        }

        // Générer un nom unique
        $ext = strtolower((string) pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }

        if (!in_array($ext, ['jpg', 'png', 'webp'], true)) {
            return null;
        }

        $filename = uniqid('article_') . '.' . $ext;

        // Valider l'upload
        if (!is_uploaded_file($file['tmp_name'])) {
            return null;
        }

        return $filename;
    }

    /**
     * Déplace un fichier uploadé
     */
    public function moveUpload(string $key, string $destination): bool
    {
        if (empty($this->files[$key])) {
            return false;
        }

        $tmpPath = $this->files[$key]['tmp_name'] ?? '';
        if (!is_uploaded_file($tmpPath)) {
            return false;
        }

        // Optimise et redimensionne les images pour limiter le poids des fichiers
        if ($this->isOptimizableImage($tmpPath)) {
            return $this->optimizeAndSaveImage($tmpPath, $destination);
        }

        return move_uploaded_file(
            $tmpPath,
            $destination
        );
    }

    private function isOptimizableImage(string $filePath): bool
    {
        $mime = mime_content_type($filePath);
        return in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true);
    }

    private function optimizeAndSaveImage(string $sourcePath, string $destination): bool
    {
        $imageInfo = getimagesize($sourcePath);
        if (!$imageInfo) {
            return false;
        }

        [$sourceWidth, $sourceHeight] = $imageInfo;
        $mime = $imageInfo['mime'] ?? '';

        $sourceImage = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($sourcePath),
            'image/png'  => imagecreatefrompng($sourcePath),
            'image/webp' => function_exists('imagecreatefromwebp') ? imagecreatefromwebp($sourcePath) : false,
            default => false
        };

        if (!$sourceImage) {
            return false;
        }

        $maxWidth = 1600;
        $maxHeight = 1600;
        $ratio = min($maxWidth / $sourceWidth, $maxHeight / $sourceHeight, 1);

        $targetWidth = max(1, (int) round($sourceWidth * $ratio));
        $targetHeight = max(1, (int) round($sourceHeight * $ratio));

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

        $saved = $saveResized($targetWidth, $targetHeight, $destination, $mime);

        if ($saved) {
            $variantWidths = [360, 485, 536, 670, 840, 1200, 1600];
            foreach ($variantWidths as $width) {
                if ($sourceWidth <= $width) {
                    continue;
                }
                $ratio = $width / $sourceWidth;
                $w = $width;
                $h = max(1, (int) round($sourceHeight * $ratio));
                $variantPath = $this->appendWidthSuffix($destination, $width);
                $saveResized($w, $h, $variantPath, $mime);
            }

            if ($mime !== 'image/webp' && function_exists('imagewebp')) {
                $webpPath = $this->changeExtension($destination, 'webp');
                $saveResized($targetWidth, $targetHeight, $webpPath, 'image/webp');

                foreach ($variantWidths as $width) {
                    if ($sourceWidth <= $width) {
                        continue;
                    }
                    $ratio = $width / $sourceWidth;
                    $w = $width;
                    $h = max(1, (int) round($sourceHeight * $ratio));
                    $variantPath = $this->appendWidthSuffix($webpPath, $width);
                    $saveResized($w, $h, $variantPath, 'image/webp');
                }
            }
        }

        imagedestroy($sourceImage);

        return (bool) $saved;
    }

    private function appendWidthSuffix(string $path, int $width): string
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

    private function changeExtension(string $path, string $newExtension): string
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

    /**
     * Valide une valeur selon un type
     */
    private function validateValue(mixed $value, ?string $type): mixed
    {
        if ($value === null || $value === '') {
            return $value;
        }

        return match ($type) {
            'int', 'integer' => (int) $value,
            'string' => (string) $value,
            'bool', 'boolean' => (bool) $value,
            'array' => is_array($value) ? $value : [$value],
            'email' => filter_var($value, FILTER_VALIDATE_EMAIL) ? $value : null,
            'url' => filter_var($value, FILTER_VALIDATE_URL) ? $value : null,
            default => $value
        };
    }

    /**
     * Récupère l'adresse IP du client
     */
    public function getIp(): string
    {
        return $this->server['HTTP_CLIENT_IP'] ?? 
               $this->server['HTTP_X_FORWARDED_FOR'] ?? 
               $this->server['REMOTE_ADDR'] ?? 
               'unknown';
    }

    /**
     * Récupère l'User-Agent
     */
    public function getUserAgent(): string
    {
        return $this->server['HTTP_USER_AGENT'] ?? '';
    }
}
