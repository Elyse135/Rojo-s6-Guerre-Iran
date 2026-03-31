<?php

class Article
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAllPublished(int $limit = 10, int $offset = 0): array
    {
        return Database::selectCached("article:getAllPublished:$limit:$offset", function() use ($limit, $offset) {
            $sql = "SELECT a.*, c.name as category_name, c.slug as category_slug
                    FROM articles a
                    LEFT JOIN categories c ON a.category_id = c.id
                    WHERE a.status = 'published'
                    ORDER BY a.published_at DESC
                    LIMIT :limit OFFSET :offset";

            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll();
        });
    }

    public function getAll(): array
    {
        return Database::selectCached('article:getAll', function() {
            $sql = "SELECT a.*, c.name as category_name
                    FROM articles a
                    LEFT JOIN categories c ON a.category_id = c.id
                    ORDER BY a.created_at DESC";

            return $this->db->query($sql)->fetchAll();
        });
    }

    public function getBySlug(string $slug): ?array
    {
        $sql = "SELECT a.*, c.name as category_name, c.slug as category_slug, u.username as author_name
                FROM articles a
                LEFT JOIN categories c ON a.category_id = c.id
                LEFT JOIN users u ON a.author_id = u.id
                WHERE a.slug = :slug AND a.status = 'published'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':slug' => $slug]);
        $article = $stmt->fetch();

        if ($article) {
            $this->incrementViews($article['id']);
            $article['views'] = (int) ($article['views'] ?? 0) + 1;
        }

        return $article ?: null;
    }

    public function getById(int $id): ?array
    {
        return Database::selectCached("article:getById:$id", function() use ($id) {
            $sql = "SELECT * FROM articles WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch() ?: null;
        });
    }

    public function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM articles WHERE slug = :slug";
        $params = [':slug' => $slug];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function getByCategory(string $categorySlug): array
    {
        return Database::selectCached("article:getByCategory:$categorySlug", function() use ($categorySlug) {
            $sql = "SELECT a.*, c.name as category_name, c.slug as category_slug
                    FROM articles a
                    JOIN categories c ON a.category_id = c.id
                    WHERE c.slug = :slug AND a.status = 'published'
                    ORDER BY a.published_at DESC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([':slug' => $categorySlug]);
            return $stmt->fetchAll();
        });
    }

    public function create(array $data): int
    {
        if (empty($data['category_id'])) {
            throw new InvalidArgumentException('category_id is required');
        }

        $sql = "INSERT INTO articles (title, slug, excerpt, content, image, image_alt,
                meta_title, meta_description, category_id, author_id, status, published_at)
                VALUES (:title, :slug, :excerpt, :content, :image, :image_alt,
                :meta_title, :meta_description, :category_id, :author_id, :status, :published_at)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':title'            => $data['title'],
            ':slug'             => $data['slug'] ?: slugify($data['title']),
            ':excerpt'          => $data['excerpt'] ?? null,
            ':content'          => $data['content'],
            ':image'            => $data['image'] ?? null,
            ':image_alt'        => $data['image_alt'] ?? null,
            ':meta_title'       => $data['meta_title'] ?? null,
            ':meta_description' => $data['meta_description'] ?? null,
            ':category_id'      => (int) $data['category_id'],
            ':author_id'        => $data['author_id'],
            ':status'           => $data['status'] ?? 'draft',
            ':published_at'     => $data['status'] === 'published' ? date('Y-m-d H:i:s') : null
        ]);

        Database::invalidateSelectCache();

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        if (empty($data['category_id'])) {
            throw new InvalidArgumentException('category_id is required');
        }

        $sql = "UPDATE articles SET
                title = :title, slug = :slug, excerpt = :excerpt, content = :content,
                image = :image, image_alt = :image_alt, meta_title = :meta_title,
                meta_description = :meta_description, category_id = :category_id,
                status = :status, published_at = :published_at
                WHERE id = :id";

        $current = $this->getById($id);
        $publishedAt = $current['published_at'];

        if ($data['status'] === 'published' && !$publishedAt) {
            $publishedAt = date('Y-m-d H:i:s');
        }

        $stmt = $this->db->prepare($sql);
        $updated = $stmt->execute([
            ':id'               => $id,
            ':title'            => $data['title'],
            ':slug'             => $data['slug'] ?: slugify($data['title']),
            ':excerpt'          => $data['excerpt'] ?? null,
            ':content'          => $data['content'],
            ':image'            => $data['image'] ?? $current['image'],
            ':image_alt'        => $data['image_alt'] ?? null,
            ':meta_title'       => $data['meta_title'] ?? null,
            ':meta_description' => $data['meta_description'] ?? null,
            ':category_id'      => (int) $data['category_id'],
            ':status'           => $data['status'] ?? 'draft',
            ':published_at'     => $publishedAt
        ]);

        $changed = $stmt->rowCount() > 0;

        if ($changed) {
            Database::invalidateSelectCache();
        }

        return $updated;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM articles WHERE id = :id");
        $deleted = $stmt->execute([':id' => $id]);
        $changed = $stmt->rowCount() > 0;

        if ($changed) {
            Database::invalidateSelectCache();
        }

        return $deleted;
    }

    public function incrementViews(int $id): void
    {
        $this->db->prepare("UPDATE articles SET views = views + 1 WHERE id = :id")
                 ->execute([':id' => $id]);
        Database::invalidateSelectCache();
    }

    public function countPublished(): int
    {
        return (int) Database::selectCached('article:countPublished', function() {
            return (int) $this->db->query("SELECT COUNT(*) FROM articles WHERE status = 'published'")->fetchColumn();
        });
    }
}
