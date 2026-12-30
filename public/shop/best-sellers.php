<?php

$pageTitle = 'Best Sellers | OUTFIQUE';

require_once __DIR__ . '/../../app/modules/catalog/services/CatalogService.php';
require_once __DIR__ . '/../../app/views/components/storefront_header.php';
require_once __DIR__ . '/../../app/views/components/storefront_navbar.php';

$products = CatalogService::getBestSellers();

?>

<main>

    <section class="home-section container">

        <div class="section-heading">
            <div>
                <p class="section-label">CUSTOMER FAVOURITES</p>
                <h2>Best Sellers</h2>
            </div>

            <p><?= count($products) ?> Products</p>
        </div>

        <div class="product-grid">

            <?php foreach ($products as $product): ?>

                <?php
                $product['image'] = !empty($product['image'])
                    ? $baseUrl . '/' . ltrim($product['image'], '/')
                    : '';

                include __DIR__ . '/../../app/views/components/product_card.php';
                ?>

            <?php endforeach; ?>

        </div>

    </section>

</main>

<?php
require_once __DIR__ . '/../../app/views/components/storefront_footer.php';
?>