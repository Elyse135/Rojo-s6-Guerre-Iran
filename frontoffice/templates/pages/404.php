<?php
$pageTitle = 'Page non trouvée | Guerre en Iran';
$pageDescription = 'La page que vous recherchez n\'existe pas.';
$categories = (new Category())->getAllWithCount();
require TEMPLATE_PATH . '/partials/header.php';
?>

    <main id="main-content" class="main">
        <section class="section section-error">
            <div class="container">
                <div class="error-content">
                    <h1>404</h1>
                    <h2>Page non trouvée</h2>
                    <p>Désolé, la page que vous recherchez n'existe pas ou a été déplacée.</p>
                    <a href="/" class="btn btn-primary">Retour à l'accueil</a>
                </div>
            </div>
        </section>
    </main>

<?php require TEMPLATE_PATH . '/partials/footer.php'; ?>
