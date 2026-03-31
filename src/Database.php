<?php

class Database
{
    private static ?PDO $instance = null;
    private static array $runtimeCache = [];

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $config = require ROOT_PATH . '/config/database.php';

            $dsn = sprintf(
                'pgsql:host=%s;port=%s;dbname=%s',
                $config['host'],
                $config['port'],
                $config['name']
            );

            try {
                self::$instance = new PDO($dsn, $config['user'], $config['pass'], [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false
                ]);
                self::$instance->exec("SET NAMES 'UTF8'");
            } catch (PDOException $e) {
                die('Erreur de connexion : ' . $e->getMessage());
            }
        }

        return self::$instance;
    }

    public static function selectCached(string $cacheKey, callable $resolver): mixed
    {
        if (array_key_exists($cacheKey, self::$runtimeCache)) {
            return self::$runtimeCache[$cacheKey];
        }

        $cacheFile = self::cacheFilePath($cacheKey);

        if (is_file($cacheFile)) {
            $cached = @unserialize((string) file_get_contents($cacheFile));
            if ($cached !== false || file_get_contents($cacheFile) === serialize(false)) {
                self::$runtimeCache[$cacheKey] = $cached;
                return $cached;
            }
        }

        $value = $resolver();
        self::$runtimeCache[$cacheKey] = $value;

        @file_put_contents($cacheFile, serialize($value), LOCK_EX);

        return $value;
    }

    public static function invalidateSelectCache(): void
    {
        self::$runtimeCache = [];
        $dir = self::cacheDirPath();

        if (!is_dir($dir)) {
            return;
        }

        foreach (glob($dir . '/*.cache') ?: [] as $file) {
            @unlink($file);
        }
    }

    private static function cacheDirPath(): string
    {
        $dir = ROOT_PATH . '/storage/cache/sql';

        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        return $dir;
    }

    private static function cacheFilePath(string $cacheKey): string
    {
        return self::cacheDirPath() . '/' . sha1($cacheKey) . '.cache';
    }

    private function __clone() {}
}
