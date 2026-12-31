<?php

require_once __DIR__ . '/../../../config/database.php';

class CatalogService
{
    public static function getAllProducts(): array
    {
        $sql = "
            SELECT
                p.id,
                p.name,
                p.description,
                p.base_price AS price,
                p.sale_price,
                p.is_featured AS is_bestseller,
                c.name AS category,
                COALESCE(parent.slug, c.slug) AS category_slug,
                (
                    SELECT pi.image_path
                    FROM product_images pi
                    WHERE pi.product_id = p.id
                    ORDER BY pi.is_primary DESC, pi.id
                    LIMIT 1
                ) AS image,
                (
                    SELECT co.name
                    FROM product_variants pv
                    JOIN colors co ON co.id = pv.color_id
                    WHERE pv.product_id = p.id AND pv.is_active = 1
                    ORDER BY pv.id
                    LIMIT 1
                ) AS color
            FROM products p
            JOIN categories c ON c.id = p.category_id
            LEFT JOIN categories parent ON parent.id = c.parent_id
            WHERE p.is_active = 1
              AND c.is_active = 1
              AND COALESCE(parent.is_active, 1) = 1
            ORDER BY p.id
        ";

        return queryDb($sql)->fetchAll();
    }

    public static function getProductById(int $id): ?array
    {
        foreach (self::getAllProducts() as $product) {
            if ((int) $product['id'] === $id) {
                return $product;
            }
        }

        return null;
    }
    public static function getProductsByCategory(string $category): array
{
    return array_values(array_filter(
        self::getAllProducts(),
        function ($product) use ($category) {
            return $product['category_slug'] === $category;
        }
    ));
}
    public static function getProductVariants(int $productId): array
    {
        $sql = "SELECT
                    pv.id,
                    pv.size_id,
                    pv.color_id,
                    s.name AS size,
                    c.name AS color,
                    c.hex_code,
                    pv.stock_quantity
                FROM product_variants pv
                JOIN sizes s ON s.id = pv.size_id
                JOIN colors c ON c.id = pv.color_id
                WHERE pv.product_id = ?
                  AND pv.is_active = 1 AND s.is_active = 1 AND c.is_active = 1";

        return queryDb($sql, [$productId])->fetchAll();
    }
    public static function getBestSellers(): array
{
    return array_values(array_filter(
        self::getAllProducts(),
        function ($product) {
            return (int)$product['is_bestseller'] === 1;
        }
    ));
}

public static function getOffers(): array
{
    return array_values(array_filter(
        self::getAllProducts(),
        function ($product) {
            return $product['sale_price'] !== null
                && $product['sale_price'] < $product['price'];
        }
    ));
}
public static function filterProducts(
    array $products,
    string $size = '',
    string $color = '',
    string $sort = '',
    float $maxPrice = 0
): array
{
    $products = array_filter($products, function ($product)
        use ($size, $color, $maxPrice) {

        $price = $product['sale_price'] ?? $product['price'];

        if ($maxPrice > 0 && $price > $maxPrice) {
            return false;
        }

        if ($size === '' && $color === '') {
            return true;
        }

        $variants = self::getProductVariants((int)$product['id']);

        foreach ($variants as $variant) {

            if (
                ($size === '' || $variant['size'] === $size) &&
                ($color === '' || $variant['color'] === $color) &&
                $variant['stock_quantity'] > 0
            ) {
                return true;
            }
        }

        return false;
    });

    $products = array_values($products);

    if ($sort === 'price_asc' || $sort === 'price_desc') {

        usort($products, function ($a, $b) use ($sort) {

            $priceA = $a['sale_price'] ?? $a['price'];
            $priceB = $b['sale_price'] ?? $b['price'];

            return $sort === 'price_asc'
                ? $priceA <=> $priceB
                : $priceB <=> $priceA;
        });
    }

    return $products;
}
}