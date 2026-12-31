<?php

require_once __DIR__ . '/../../../config/database.php';

class CatalogService
{
    public const CATEGORIES = [
        'men' => 'Men', 'women' => 'Women', 'kids' => 'Kids', 'accessories' => 'Accessories',
    ];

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

        $products = queryDb($sql)->fetchAll();
        foreach ($products as $index => $product) {
            if ($product['image'] && !is_file(dirname(__DIR__, 4) . '/public/' . ltrim($product['image'], '/'))) {
                $products[$index]['image'] = null;
            }
        }
        return $products;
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
                  AND pv.is_active = 1 AND s.is_active = 1 AND c.is_active = 1
                ORDER BY s.sort_order, s.id, pv.id";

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
    // One inventory query per listing. Keep size and color on the same in-stock row.
    public static function availableVariants(array $products): array
    {
        if (!$products) {
            return [];
        }
        $ids = array_column($products, 'id');
        $params = implode(',', array_fill(0, count($ids), '?'));
        return queryDb("SELECT v.product_id, s.name AS size, c.name AS color
            FROM product_variants v
            JOIN sizes s ON s.id = v.size_id AND s.is_active = 1
            JOIN colors c ON c.id = v.color_id AND c.is_active = 1
            WHERE v.is_active = 1 AND v.stock_quantity > 0 AND v.product_id IN ($params)
            ORDER BY s.sort_order, s.id, c.name", $ids)->fetchAll();
    }

public static function filterProducts(
    array $products,
    string $size = '',
    string $color = '',
    string $sort = '',
    float $maxPrice = 0,
    ?array $available = null
): array
{
    $matching = null;
    if ($size !== '' || $color !== '') {
        $matching = [];
        foreach ($available ?? self::availableVariants($products) as $row) {
            if (($size === '' || $row['size'] === $size) &&
                ($color === '' || $row['color'] === $color)) {
                $matching[$row['product_id']] = true;
            }
        }
    }

    $products = array_values(array_filter($products, static function ($product) use ($matching, $maxPrice) {
        $price = $product['sale_price'] ?? $product['price'];
        return ($maxPrice <= 0 || $price <= $maxPrice)
            && ($matching === null || isset($matching[$product['id']]));
    }));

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