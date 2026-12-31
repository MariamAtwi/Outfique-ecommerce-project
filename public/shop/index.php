<?php

$pageTitle = 'Shop | OUTFIQUE';

require_once __DIR__ . '/../../app/modules/catalog/services/CatalogService.php';
require_once __DIR__ . '/../../app/views/components/storefront_header.php';
require_once __DIR__ . '/../../app/views/components/storefront_navbar.php';

$category = $_GET['category'] ?? '';
if (!is_string($category) || !isset(CatalogService::CATEGORIES[$category])) {
    $category = '';
}

$size = is_string($_GET['size'] ?? null) ? $_GET['size'] : '';
$color = is_string($_GET['color'] ?? null) ? $_GET['color'] : '';
$sort = is_string($_GET['sort'] ?? null) ? $_GET['sort'] : '';
$maxPrice = max(0, (float)(filter_input(INPUT_GET, 'max_price', FILTER_VALIDATE_FLOAT) ?: 0));

$catalog = $category === '' ? CatalogService::getAllProducts() : CatalogService::getProductsByCategory($category);
$available = CatalogService::availableVariants($catalog);
$products = CatalogService::filterProducts($catalog, $size, $color, $sort, $maxPrice, $available);
$sizes = array_unique(array_column($available, 'size'));
$colors = array_unique(array_column($available, 'color'));
sort($colors);

?>

<main>

    <section class="home-section container">

        <div class="section-heading">
            <div>
                <p class="section-label">THE OUTFIQUE COLLECTION</p>
                <h2>Shop All</h2>
            </div>

            <p><?= count($products) ?> Products</p>
        </div>
<form method="GET" class="filter-bar">

    <select name="category" aria-label="Category">
        <option value="">All Categories</option>
        <?php foreach (CatalogService::CATEGORIES as $slug => $label): ?>
            <option value="<?= $slug ?>" <?= $category === $slug ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
    </select>

    <select name="size">
        <option value="">All Sizes</option>

        <?php foreach ($sizes as $item): ?>
            <option value="<?= htmlspecialchars($item) ?>"
                <?= $size === $item ? 'selected' : '' ?>>
                <?= htmlspecialchars($item) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="color">
        <option value="">All Colours</option>

        <?php foreach ($colors as $item): ?>
            <option value="<?= htmlspecialchars($item) ?>"
                <?= $color === $item ? 'selected' : '' ?>>
                <?= htmlspecialchars($item) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="number"
           name="max_price"
           placeholder="Maximum price ($)"
           min="0"
           step="0.01"
           value="<?= $maxPrice > 0 ? $maxPrice : '' ?>">

    <select name="sort">
        <option value="">Sort by</option>

        <option value="price_asc"
            <?= $sort === 'price_asc' ? 'selected' : '' ?>>
            Price: Low to High
        </option>

        <option value="price_desc"
            <?= $sort === 'price_desc' ? 'selected' : '' ?>>
            Price: High to Low
        </option>
    </select>

    <button type="submit" class="btn btn-primary">
        Apply Filters
    </button>

    <a href="index.php">Reset</a>

</form>
<?php if (empty($products)): ?>

    <p class="empty-products">
        No products match your selection.
        Please try different filters.
    </p>

<?php endif; ?>
        <div class="product-grid">

            <?php foreach ($products as $product): ?>

                <?php
                if (!empty($product['image'])) {
                   $product['image'] = $baseUrl . '/' . ltrim($product['image'], '/');
                } else {
                    $product['image'] = '';
                }

                include __DIR__ . '/../../app/views/components/product_card.php';
                ?>

            <?php endforeach; ?>

        </div>

    </section>

</main>

<?php
require_once __DIR__ . '/../../app/views/components/storefront_footer.php';
?>