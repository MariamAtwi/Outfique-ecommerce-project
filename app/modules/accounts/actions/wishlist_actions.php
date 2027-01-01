
<?php

requireCustomer();

require_once __DIR__ . '/../models/WishlistModel.php';

$userId = (int) currentUser()['id'];

$productId = filter_var(
    $_POST['product_id'] ?? null,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if (!$productId) {
    throw new DomainException('Invalid product.');
}

// Verify that the product exists and is active.
$product = queryDb(
    'SELECT id
     FROM products
     WHERE id = ? AND is_active = 1',
    [$productId]
)->fetch();

if (!$product) {
    throw new DomainException('This product is unavailable.');
}

if ($action === 'wishlist_add') {

    wishlistAdd($userId, (int) $productId);

    $message = 'Product added to your wishlist.';

} elseif ($action === 'wishlist_remove') {

    wishlistRemove($userId, (int) $productId);

    $message = 'Product removed from your wishlist.';

} else {

    throw new DomainException('Invalid wishlist action.');

}

// Allow only known internal destinations.
$returnTo = $_POST['return_to'] ?? 'account/wishlist.php';

if (
    $returnTo !== 'account/wishlist.php'
    && !preg_match('/^shop\/product\.php\?id=\d+$/', $returnTo)
) {
    $returnTo = 'account/wishlist.php';
}

redirect($returnTo, $message);
