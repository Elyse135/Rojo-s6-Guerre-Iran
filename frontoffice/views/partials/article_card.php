<article class="article-card">
    <a href="/article/<?= e($article['slug']) ?>" class="card-link">
        <?php if (!empty($article['image'])): ?>
            <figure class="card-image">
                 <img src="<?= e(assetUrl('/uploads/' . $article['image'])) ?>"
                     alt="<?= e($article['image_alt'] ?? $article['title']) ?>"
                     loading="lazy"
                     width="400"
                     height="250">
            </figure>
        <?php else: ?>
            <figure class="card-image card-image--placeholder">
                <div class="placeholder-icon" aria-hidden="true">📰</div>
            </figure>
        <?php endif; ?>

        <div class="card-content">
            <?php if (!empty($article['category_name'])): ?>
                <span class="card-category"><?= e($article['category_name']) ?></span>
            <?php endif; ?>

            <h3 class="card-title"><?= e($article['title']) ?></h3>

            <?php if (!empty($article['excerpt'])): ?>
                <p class="card-excerpt"><?= e(truncate($article['excerpt'], 120)) ?></p>
            <?php endif; ?>

            <div class="card-meta">
                <time datetime="<?= $article['published_at'] ?>">
                    <?= formatDate($article['published_at']) ?>
                </time>
                <?php if (isset($article['views'])): ?>
                    <span class="card-views"><?= number_format($article['views']) ?> vues</span>
                <?php endif; ?>
            </div>
        </div>
    </a>
</article>
