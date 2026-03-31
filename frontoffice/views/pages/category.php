<?php require VIEW_PATH . '/partials/header.php'; ?>

    <main id="main-content" class="main">
        <section class="section section-category">
            <div class="container">
                <header class="category-header">
                    <h1><?= e($category['name']) ?></h1>
                    <?php if (!empty($category['description'])): ?>
                        <p class="category-description"><?= e($category['description']) ?></p>
                    <?php endif; ?>
                    <p class="category-count"><?= count($articles) ?> article(s)</p>
                </header>

                <?php if (empty($articles)): ?>
                    <p class="no-content">Aucun article dans cette catégorie.</p>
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

                <a href="/" class="btn btn-primary">← Retour à l'accueil</a>
            </div>
        </section>
    </main>

<?php require VIEW_PATH . '/partials/footer.php'; ?>
