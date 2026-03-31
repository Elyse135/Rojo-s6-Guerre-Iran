<?php

class Category
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        return Database::selectCached('category:getAll', function() {
            return $this->db->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
        });
    }

    public function getBySlug(string $slug): ?array
    {
        return Database::selectCached("category:getBySlug:$slug", function() use ($slug) {
            $stmt = $this->db->prepare("SELECT * FROM categories WHERE slug = :slug");
            $stmt->execute([':slug' => $slug]);
            return $stmt->fetch() ?: null;
        });
    }

    public function getById(int $id): ?array
    {
        return Database::selectCached("category:getById:$id", function() use ($id) {
            $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch() ?: null;
        });
    }

    public function getAllWithCount(): array
    {
        return Database::selectCached('category:getAllWithCount', function() {
            $sql = "SELECT c.*, COUNT(a.id) as article_count
                    FROM categories c
                    LEFT JOIN articles a ON c.id = a.category_id AND a.status = 'published'
                    GROUP BY c.id
                    ORDER BY c.name ASC";

            return $this->db->query($sql)->fetchAll();
        });
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("INSERT INTO categories (name, slug, description)
                                    VALUES (:name, :slug, :description)");

        $stmt->execute([
            ':name' => $data['name'],
            ':slug' => $data['slug'] ?: slugify($data['name']),
            ':description' => $data['description'] ?? null
        ]);

        Database::invalidateSelectCache();

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("UPDATE categories
                                    SET name = :name, slug = :slug, description = :description
                                    WHERE id = :id");

        $updated = $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':slug' => $data['slug'] ?: slugify($data['name']),
            ':description' => $data['description'] ?? null
        ]);

        $changed = $stmt->rowCount() > 0;

        if ($changed) {
            Database::invalidateSelectCache();
        }

        return $updated;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = :id");
        $deleted = $stmt->execute([':id' => $id]);
        $changed = $stmt->rowCount() > 0;

        if ($changed) {
            Database::invalidateSelectCache();
        }

        return $deleted;
    }

    public function countArticles(int $id): int
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM articles WHERE category_id = :id");
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetchColumn();
    }
}
