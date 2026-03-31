    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>À propos</h3>
                    <p>Site d'information indépendant sur le conflit en Iran. Analyses, actualités et témoignages.</p>
                </div>

                <div class="footer-section">
                    <h3>Catégories</h3>
                    <ul>
                        <?php if (isset($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <li><a href="/categorie/<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></a></li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3>Liens</h3>
                    <ul>
                        <li><a href="/admin" rel="nofollow">Administration</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Guerre en Iran. Projet éducatif.</p>
            </div>
        </div>
    </footer>

    <script src="/static/js/main.js" defer></script>
</body>
</html>
