<?php

require_once __DIR__ . '/../../app/modules/catalog/services/CatalogService.php';

$category = $_GET['category'] ?? '';

$categories = [
    'men' => 'Men',
    'women' => 'Women',
    'kids' => 'Kids',
    'accessories' => 'Accessories'
];

if (!is_string($category) || !isset($categories[$category])) {
    header('Location: index.php');
    exit;
}

$pageTitle = $categories[$category] . ' | OUTFIQUE';

$size = is_string($_GET['size'] ?? null) ? $_GET['size'] : '';
$color = is_string($_GET['color'] ?? null) ? $_GET['color'] : '';
$sort = is_string($_GET['sort'] ?? null) ? $_GET['sort'] : '';

$maxPrice = max(0, (float)(filter_input(
    INPUT_GET, 'max_price', FILTER_VALIDATE_FLOAT
) ?: 0));

$products = CatalogService::filterProducts(
    CatalogService::getProductsByCategory($category),
    $size,
    $color,
    $sort,
    $maxPrice
);

$sizes = queryDb("SELECT name FROM sizes WHERE is_active = 1 ORDER BY sort_order, id")->fetchAll();

$colors = queryDb("SELECT name FROM colors WHERE is_active = 1 ORDER BY name")->fetchAll();

require_once __DIR__ . '/../../app/views/components/storefront_header.php';
require_once __DIR__ . '/../../app/views/components/storefront_navbar.php';

?>

<main>

    <section class="home-section container">

        <div class="section-heading">
            <div>
                <p class="section-label">THE OUTFIQUE COLLECTION</p>

                <h2><?= htmlspecialchars($categories[$category]) ?></h2>
            </div>

            <p><?= count($products) ?> Products</p>
        </div>
<form method="GET" class="filter-bar">
<input type="hidden" name="category"
       value="<?= htmlspecialchars($category) ?>">
    <select name="size">
        <option value="">All Sizes</option>

        <?php foreach ($sizes as $item): ?>
            <option value="<?= htmlspecialchars($item['name']) ?>"
                <?= $size === $item['name'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($item['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <select name="color">
        <option value="">All Colours</option>

        <?php foreach ($colors as $item): ?>
            <option value="<?= htmlspecialchars($item['name']) ?>"
                <?= $color === $item['name'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($item['name']) ?>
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

    <a href="category.php?category=<?= urlencode($category) ?>">
    Reset
</a>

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
                $product['image'] = !empty($product['image'])
                    ? $baseUrl . '/' . ltrim($product['image'], '/')
                    : '';

                $product['color'] = $product['color'] ?? '';

include __DIR__ . '/../../app/views/components/product_card.php';
?>

<?php endforeach; ?>

        </div>

    </section>

</main>

<?php
require_once __DIR__ . '/../../app/views/components/storefront_footer.php';
?>