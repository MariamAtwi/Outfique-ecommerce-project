<?php
$pageTitle = 'OUTFIQUE | Fashion • Style • You';
require_once __DIR__ . '/../app/modules/catalog/services/CatalogService.php';
require_once __DIR__ . '/../app/views/components/storefront_header.php';
require_once __DIR__ . '/../app/views/components/storefront_navbar.php';
?>

<main>

    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-content">
            <p>THE OUTFIQUE COLLECTION</p>

            <h1>Dress Beyond <em>Ordinary.</em></h1>

            <p>
                A study in quiet confidence.
                Discover modern fashion and timeless pieces.
            </p>

            <a href="<?= $baseUrl ?>/shop/index.php"
               class="btn btn-primary">
                Explore the Collection &rarr;
            </a>
        </div>

        <img class="hero-image"
             src="<?= $baseUrl ?>/assets/images/hero.PNG"
             alt="OUTFIQUE fashion collection">

    </section>

    <!-- Categories Section -->
    <section class="home-section container">

    <div class="section-heading">
        <div>
            <p class="section-label">01 / THE NEW SEASON</p>
            <h2>The New Edit</h2>
        </div>

        <a href="<?= $baseUrl ?>/shop/index.php">
    VIEW ALL NEW &nearr;
</a>
    </div>

    <div class="product-grid">

       

    <?php
    $products = array_slice(array_filter(CatalogService::getAllProducts(), fn($p) => !empty($p['image'])), 0, 4);
    

foreach ($products as $product) {

    $product['image'] = !empty($product['image'])
        ? $baseUrl . '/' . ltrim($product['image'], '/')
        : '';

    include __DIR__ . '/../app/views/components/product_card.php';
}
    ?>

</div>
</section>
</main>

<?php
require_once __DIR__ . '/../app/views/components/storefront_footer.php';
?>
