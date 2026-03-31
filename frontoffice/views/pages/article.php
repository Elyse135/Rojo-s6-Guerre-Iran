<?php require VIEW_PATH . '/partials/header.php'; ?>

    <main id="main-content" class="main">
        <article class="article-single" itemscope itemtype="https://schema.org/Article">
            <div class="container">
                <header class="article-header">
                    <?php if (!empty($article['category_name'])): ?>
                        <a href="/categorie/<?= e($article['category_slug']) ?>" class="article-category">
                            <?= e($article['category_name']) ?>
                        </a>
                    <?php endif; ?>

                    <h1 itemprop="headline"><?= e($article['title']) ?></h1>

                    <div class="article-meta">
                        <span itemprop="author" itemscope itemtype="https://schema.org/Person">
                            Par <span itemprop="name"><?= e($article['author_name'] ?? 'Rédaction') ?></span>
                        </span>
                        <time datetime="<?= $article['published_at'] ?>" itemprop="datePublished">
                            <?= formatDate($article['published_at']) ?>
                        </time>
                        <span class="article-views"><?= number_format($article['views']) ?> lectures</span>
                    </div>
                </header>

                <?php if (!empty($article['image'])): ?>
                    <?php
                        $imgPath = '/uploads/' . $article['image'];
                        $fallbackPath = responsiveImageFallbackWithExt($imgPath, 800, 'webp');
                        if ($fallbackPath === $imgPath) {
                            $fallbackPath = responsiveImageFallback($imgPath, 800);
                        }
                        $srcset = responsiveImageSrcset($imgPath, [800, 1200, 1600]);
                        $webpSrcset = responsiveImageSrcsetWithExt($imgPath, 'webp', [800, 1200, 1600]);
                    ?>
                    <figure class="article-image">
                        <picture>
                            <?php if ($webpSrcset !== ''): ?>
                                <source type="image/webp" srcset="<?= e($webpSrcset) ?>" sizes="(max-width: 900px) 100vw, 800px">
                            <?php endif; ?>
                            <img src="<?= e(assetUrl($fallbackPath)) ?>"<?= $srcset !== '' ? ' srcset="' . e($srcset) . '" sizes="(max-width: 900px) 100vw, 800px"' : '' ?>
                             alt="<?= e($article['image_alt'] ?? $article['title']) ?>"
                             itemprop="image"
                             width="1200"
                             height="630">
                        </picture>
                    </figure>
                <?php endif; ?>

                <?php if (!empty($article['excerpt'])): ?>
                    <div class="article-excerpt" itemprop="description">
                        <p><strong><?= e($article['excerpt']) ?></strong></p>
                    </div>
                <?php endif; ?>

                <div class="article-content" itemprop="articleBody">
                    <?= $article['content'] ?>
                </div>

                <aside class="article-share">
                    <h2>Partager cet article</h2>
                    <div class="share-buttons">
                        <a href="https://twitter.com/intent/tweet?url=<?= urlencode(SITE_URL . '/article/' . $article['slug']) ?>&text=<?= urlencode($article['title']) ?>"
                           target="_blank" rel="noopener noreferrer" class="share-btn share-twitter"
                           aria-label="Partager cet article sur Twitter">
                            Twitter
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(SITE_URL . '/article/' . $article['slug']) ?>"
                           target="_blank" rel="noopener noreferrer" class="share-btn share-facebook"
                           aria-label="Partager cet article sur Facebook">
                            Facebook
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?= urlencode(SITE_URL . '/article/' . $article['slug']) ?>"
                           target="_blank" rel="noopener noreferrer" class="share-btn share-linkedin"
                           aria-label="Partager cet article sur LinkedIn">
                            LinkedIn
                        </a>
                    </div>
                </aside>
            </div>
        </article>

        <?php if (!empty($relatedArticles)): ?>
            <section class="section section-related">
                <div class="container">
                    <h2 class="section-title">Articles Similaires</h2>
                    <div class="articles-grid articles-grid--small">
                        <?php foreach ($relatedArticles as $article): ?>
                            <?php require VIEW_PATH . '/partials/article_card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </main>

<?php require VIEW_PATH . '/partials/footer.php'; ?>
