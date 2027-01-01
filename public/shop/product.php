<?php

require_once __DIR__ . '/../../app/modules/orders/bootstrap.php';
require_once __DIR__ . '/../../app/modules/catalog/services/CatalogService.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$product = $id ? CatalogService::getProductById($id) : null;

if (!$product) {
    header('Location: index.php');
    exit;
}

$isWishlisted = false;
if (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'customer') {
    $isWishlisted = (bool) queryDb(
        'SELECT 1 FROM wishlists WHERE user_id = ? AND product_id = ? LIMIT 1',
        [(int) $_SESSION['user_id'], $id]
    )->fetchColumn();
}

$variants = CatalogService::getProductVariants($id);
foreach ($variants as $index => $variant) {
    $inBag = (int) ($_SESSION['bag'][$variant['id']] ?? 0);
    $variants[$index]['remaining'] = max(0, min(999, (int) $variant['stock_quantity']) - $inBag);
}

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

            <?php else: ?>
                <span class="catalog-placeholder" aria-label="Photo coming soon" role="img">O</span>
            <?php endif; ?>

        </div>

        <div class="product-description">

            <p class="section-label">
                <?= htmlspecialchars($product['category']) ?>
            </p>

            <h1><?= htmlspecialchars($product['name']) ?></h1>

            <h2>$<?= number_format($product['sale_price'] ?? $product['price'], 2) ?></h2>

            <p><?= htmlspecialchars($product['description'] ?? '') ?></p>
<form class="product-options" method="post" action="<?= escape(url('actions/orders/cart.php')) ?>">
    <?php \Orders\postFields(); ?>
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="variant_id" id="variant-id">

    <label for="size">Size</label>

    <select id="size" required>
        <option value="">Select size</option>

        <?php foreach (array_unique(array_column($variants, 'size')) as $size): ?>

            <option value="<?= htmlspecialchars($size) ?>">
                <?= htmlspecialchars($size) ?>
            </option>

        <?php endforeach; ?>
    </select>

    <label for="color">Colour</label>

    <select id="color" required>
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
           min="1" step="1" required disabled>
    <p id="stock-message" aria-live="polite"></p>
    <button type="submit" id="add-to-cart" class="btn btn-primary" disabled>
        Add to Cart
    </button>

</form>




        </div>

    </div>
<script>
const variants = <?= json_encode($variants, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

const size = document.getElementById('size');
const color = document.getElementById('color');
const quantity = document.getElementById('quantity');
const stockMessage = document.getElementById('stock-message');
const variantId = document.getElementById('variant-id');
const addButton = document.getElementById('add-to-cart');

function checkStock() {
    variantId.value = '';
    addButton.disabled = true;
    quantity.disabled = true;
    if (!size.value || !color.value) {
        stockMessage.textContent = '';
        return;
    }

    const variant = variants.find(v =>
        v.size === size.value &&
        v.color === color.value
    );

    if (variant && variant.remaining > 0) {
        quantity.disabled = false;
        quantity.max = variant.remaining;
        if (!quantity.validity.valid) {
            stockMessage.textContent = 'Enter a whole quantity from 1 to ' + variant.remaining + '.';
            stockMessage.style.color = 'red';
            return;
        }
        variantId.value = variant.id;
        addButton.disabled = false;
        stockMessage.textContent = 'In stock';
        stockMessage.style.color = 'green';
    } else {
        stockMessage.textContent = variant && variant.stock_quantity > 0
            ? 'Maximum quantity already in cart' : 'Out of stock';
        stockMessage.style.color = 'red';
    }
}

size.addEventListener('change', checkStock);
color.addEventListener('change', checkStock);
quantity.addEventListener('input', checkStock);
addButton.form.addEventListener('submit', event => {
    checkStock();
    if (addButton.disabled) event.preventDefault();
});
window.addEventListener('pageshow', checkStock);

checkStock();
</script>
</main>

<?php
require_once __DIR__ . '/../../app/views/components/storefront_footer.php';
?>
