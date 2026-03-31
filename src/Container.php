<?php

class Container
{
    private array $services = [];
    private array $singletons = [];

    /**
     * Enregistre un service/objet unique (Singleton)
     */
    public function singleton(string $key, callable $resolver): void
    {
        if (!isset($this->singletons[$key])) {
            $this->singletons[$key] = $resolver($this);
        }
    }

    /**
     * Enregistre un service réutilisable
     */
    public function set(string $key, callable $resolver): void
    {
        $this->services[$key] = $resolver;
    }

    /**
     * Récupère un singleton
     */
    public function get(string $key): mixed
    {
        if (isset($this->singletons[$key])) {
            return $this->singletons[$key];
        }

        if (isset($this->services[$key])) {
            return call_user_func($this->services[$key], $this);
        }

        throw new Exception("Service '{$key}' not found in container");
    }

    /**
     * Vérifie si un service existe
     */
    public function has(string $key): bool
    {
        return isset($this->singletons[$key]) || isset($this->services[$key]);
    }

    /**
     * Construit une instance directement (utile pour les tests)
     */
    public function make(string $className, array $params = []): object
    {
        return new $className(...$params);
    }
}
