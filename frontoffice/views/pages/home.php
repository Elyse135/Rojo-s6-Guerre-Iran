<?php require VIEW_PATH . '/partials/header.php'; ?>

    <main id="main-content" class="main">
        <section class="hero">
            <div class="container">
                <h1>Guerre en Iran</h1>
                <p class="hero-subtitle">Comprendre le conflit, ses origines et ses conséquences</p>
            </div>
        </section>

        <section class="section section-articles">
            <div class="container">
                <h2 class="section-title">Derniers Articles</h2>

                <?php if (empty($articles)): ?>
                    <p class="no-content">Aucun article publié pour le moment.</p>
                <?php else: ?>
                    <div class="articles-grid">
                        <?php foreach ($articles as $index => $article): ?>
                            <?php
                                $imageLoading = $index === 0 ? 'eager' : 'lazy';
                                $imagePriority = $index === 0 ? 'high' : '';
                                require VIEW_PATH . '/partials/article_card.php';
                            ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="section section-categories">
            <div class="container">
                <h2 class="section-title">Explorer par Catégorie</h2>

                <div class="categories-grid">
                    <?php foreach ($categories as $cat): ?>
                        <a href="/categorie/<?= e($cat['slug']) ?>" class="category-card">
                            <h3><?= e($cat['name']) ?></h3>
                            <p><?= e($cat['description'] ?? '') ?></p>
                            <span class="category-count"><?= $cat['article_count'] ?> article(s)</span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

<?php require VIEW_PATH . '/partials/footer.php'; ?>
