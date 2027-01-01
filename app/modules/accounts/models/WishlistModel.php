
<?php

/**
 * Check whether a product is already saved.
 */
function wishlistIsSaved(int $userId, int $productId): bool
{
    return (bool) queryDb(
        'SELECT 1
         FROM wishlists
         WHERE user_id = ? AND product_id = ?
         LIMIT 1',
        [$userId, $productId]
    )->fetchColumn();
}

/**
 * Get the number of saved products.
 */
function wishlistCount(int $userId): int
{
    return (int) queryDb(
        'SELECT COUNT(*)
         FROM wishlists
         WHERE user_id = ?',
        [$userId]
    )->fetchColumn();
}

/**
 * Add a product to the wishlist.
 */
function wishlistAdd(int $userId, int $productId): void
{
    queryDb(
        'INSERT IGNORE INTO wishlists (user_id, product_id)
         VALUES (?, ?)',
        [$userId, $productId]
    );
}

/**
 * Remove a product from the wishlist.
 */
function wishlistRemove(int $userId, int $productId): void
{
    queryDb(
        'DELETE FROM wishlists
         WHERE user_id = ? AND product_id = ?',
        [$userId, $productId]
    );
}

/**
 * Get all wishlist products with their primary images.
 */
function wishlistGetProducts(int $userId): array
{
    $products = queryDb(
        "SELECT
            p.id,
            p.name,
            p.description,
            p.base_price AS price,
            p.sale_price,
            c.name AS category,
            (
                SELECT pi.image_path
                FROM product_images pi
                WHERE pi.product_id = p.id
                ORDER BY pi.is_primary DESC, pi.sort_order ASC, pi.id ASC
                LIMIT 1
            ) AS image,
            w.created_at
        FROM wishlists w
        INNER JOIN products p ON p.id = w.product_id
        INNER JOIN categories c ON c.id = p.category_id
        WHERE w.user_id = ?
          AND p.is_active = 1
          AND c.is_active = 1
        ORDER BY w.created_at DESC",
        [$userId]
    )->fetchAll();

    return $products;
}
