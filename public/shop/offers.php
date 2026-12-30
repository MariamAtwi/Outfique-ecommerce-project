<?php

$pageTitle = 'Offers | OUTFIQUE';

require_once __DIR__ . '/../../app/modules/catalog/services/CatalogService.php';
require_once __DIR__ . '/../../app/views/components/storefront_header.php';
require_once __DIR__ . '/../../app/views/components/storefront_navbar.php';

$products = CatalogService::getOffers();

?>

<main>

    <section class="home-section container">

        <div class="section-heading">
            <div>
                <p class="section-label">EXCLUSIVE OFFERS</p>
                <h2>Special Offers</h2>
            </div>

            <p><?= count($products) ?> Products</p>
        </div>

        <?php if (empty($products)): ?>

            <p>No offers available at the moment.</p>

        <?php else: ?>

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

        <?php endif; ?>

    </section>

</main>

<?php
require_once __DIR__ . '/../../app/views/components/storefront_footer.php';
?>