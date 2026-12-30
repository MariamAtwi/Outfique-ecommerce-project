<?php

require_once __DIR__ . '/../../app/modules/catalog/services/SearchService.php';

$keyword = $_GET['q'] ?? '';
$keyword = is_string($keyword) ? trim($keyword) : '';

$products = SearchService::searchProducts($keyword);

$pageTitle = 'Search | OUTFIQUE';

require_once __DIR__ . '/../../app/views/components/storefront_header.php';
require_once __DIR__ . '/../../app/views/components/storefront_navbar.php';

?>

<main>

    <section class="home-section container">

        <div class="section-heading">
            <div>
                <p class="section-label">DISCOVER OUTFIQUE</p>
                <h2>Search Results</h2>

                <p>Results for "<?= htmlspecialchars($keyword) ?>"</p>
            </div>

            <p><?= count($products) ?> Products</p>
        </div>

        <?php if (empty($products)): ?>

            <p><?= $keyword === '' 
                ? 'Enter a search keyword.'
                : 'No matching products found.' ?></p>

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