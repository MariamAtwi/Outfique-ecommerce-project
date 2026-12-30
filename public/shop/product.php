<?php

require_once __DIR__ . '/../../app/modules/catalog/services/CatalogService.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$product = $id ? CatalogService::getProductById($id) : null;

if (!$product) {
    header('Location: index.php');
    exit;
}

$variants = CatalogService::getProductVariants($id);

$pageTitle = $product['name'] . ' | OUTFIQUE';

require_once __DIR__ . '/../../app/views/components/storefront_header.php';
require_once __DIR__ . '/../../app/views/components/storefront_navbar.php';

?>

<main class="container home-section">

    <div class="product-details">

        <div class="product-gallery">

            <?php if (!empty($product['image'])): ?>

                <img src="<?= htmlspecialchars($baseUrl . '/' . ltrim($product['image'], '/')) ?>"
                     alt="<?= htmlspecialchars($product['name']) ?>">

            <?php endif; ?>

        </div>

        <div class="product-description">

            <p class="section-label">
                <?= htmlspecialchars($product['category']) ?>
            </p>

            <h1><?= htmlspecialchars($product['name']) ?></h1>

            <h2>$<?= number_format($product['sale_price'] ?? $product['price'], 2) ?></h2>

            <p><?= htmlspecialchars($product['description'] ?? '') ?></p>
            <div class="product-options">

    <label for="size">Size</label>

    <select id="size" name="size" required>
        <option value="">Select size</option>

        <?php foreach (array_unique(array_column($variants, 'size')) as $size): ?>

            <option value="<?= htmlspecialchars($size) ?>">
                <?= htmlspecialchars($size) ?>
            </option>

        <?php endforeach; ?>
    </select>

    <label for="color">Colour</label>

    <select id="color" name="color" required>
        <option value="">Select colour</option>

        <?php foreach (array_unique(array_column($variants, 'color')) as $color): ?>

            <option value="<?= htmlspecialchars($color) ?>">
                <?= htmlspecialchars($color) ?>
            </option>

        <?php endforeach; ?>
    </select>

    <label for="quantity">Quantity</label>

    <input type="number"
           id="quantity"
           name="quantity"
           value="1"
           min="1">
<p id="stock-message"></p>
    <button type="button" class="btn btn-primary" disabled>
        Add to Cart
    </button>

</div>

        </div>

    </div>
<script>
const variants = <?= json_encode($variants, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

const size = document.getElementById('size');
const color = document.getElementById('color');
const quantity = document.getElementById('quantity');
const stockMessage = document.getElementById('stock-message');

function checkStock() {
    if (!size.value || !color.value) {
        stockMessage.textContent = '';
        quantity.disabled = true;
        return;
    }

    const variant = variants.find(v =>
        v.size === size.value &&
        v.color === color.value
    );

    if (variant && Number(variant.stock_quantity) > 0) {
        quantity.disabled = false;
        quantity.max = variant.stock_quantity;

        if (Number(quantity.value) > Number(variant.stock_quantity)) {
            quantity.value = variant.stock_quantity;
        }

        stockMessage.textContent = 'In stock';
        stockMessage.style.color = 'green';
    } else {
        quantity.disabled = true;
        stockMessage.textContent = 'Out of stock';
        stockMessage.style.color = 'red';
    }
}

size.addEventListener('change', checkStock);
color.addEventListener('change', checkStock);
quantity.addEventListener('change', checkStock);

checkStock();
</script>
</main>

<?php
require_once __DIR__ . '/../../app/views/components/storefront_footer.php';
?>