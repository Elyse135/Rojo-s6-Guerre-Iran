<article class="article-card">
    <a href="/article/<?= e($article['slug']) ?>" class="card-link">
        <?php if (!empty($article['image'])): ?>
            <?php
                $imgPath = '/uploads/' . $article['image'];
                $fallbackPath = responsiveImageFallbackWithExt($imgPath, 536, 'webp');
                if ($fallbackPath === $imgPath) {
                    $fallbackPath = responsiveImageFallback($imgPath, 536);
                }
                $srcset = responsiveImageSrcset($imgPath, [360, 485, 536, 670, 840]);
                $webpSrcset = responsiveImageSrcsetWithExt($imgPath, 'webp', [360, 485, 536, 670, 840]);
                $imgLoading = $imageLoading ?? 'lazy';
                $imgPriority = $imagePriority ?? '';
                $priorityAttr = $imgPriority !== '' ? ' fetchpriority="' . e($imgPriority) . '"' : '';
            ?>
            <figure class="card-image">
                <picture>
                    <?php if ($webpSrcset !== ''): ?>
                        <source type="image/webp" srcset="<?= e($webpSrcset) ?>" sizes="(max-width: 640px) 100vw, (max-width: 1200px) 50vw, 840px">
                    <?php endif; ?>
                    <img src="<?= e(assetUrl($fallbackPath)) ?>"<?= $srcset !== '' ? ' srcset="' . e($srcset) . '" sizes="(max-width: 640px) 100vw, (max-width: 1200px) 50vw, 840px"' : '' ?>
                        alt="<?= e($article['image_alt'] ?? $article['title']) ?>"
                        loading="<?= e($imgLoading) ?>"<?= $priorityAttr ?>
                        decoding="async"
                        width="840"
                        height="525">
                </picture>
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
