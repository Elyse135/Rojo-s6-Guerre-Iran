<?php require VIEW_PATH . '/partials/header.php'; ?>

    <main id="main-content" class="main">
        <section class="hero">
            <div class="container">
                <h1>Tous les Articles</h1>
                <p class="hero-subtitle">Retrouvez tous les articles sur le conflit en Iran</p>
            </div>
        </section>

        <section class="section section-articles">
            <div class="container">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2 class="section-title">Articles</h2>
                    <span style="color: #718096; font-size: 0.9rem;"><?= count($articles) ?> article(s)</span>
                </div>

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
    </main>

<?php require VIEW_PATH . '/partials/footer.php'; ?>
