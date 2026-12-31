<?php

require_once __DIR__ . '/CatalogService.php';

class SearchService
{
    public static function searchProducts(string $keyword): array
    {
        $keyword = strtolower(trim($keyword));

$aliases = [
    'woman' => 'women',
    'man' => 'men',
    'kid' => 'kids',
    'child' => 'kids',
    'children' => 'kids',
    'accessory' => 'accessories'
];

$keyword = $aliases[$keyword] ?? $keyword;

        if ($keyword === '') {
            return [];
        }

        if (isset(CatalogService::CATEGORIES[$keyword])) {
            return CatalogService::getProductsByCategory($keyword);
        }

        $products = CatalogService::getAllProducts();

        return array_values(array_filter(
            $products,
            function ($product) use ($keyword) {
                return
                    stripos($product['name'], $keyword) !== false ||
                    stripos($product['category'], $keyword) !== false ||
                    stripos($product['description'] ?? '', $keyword) !== false;
            }
        ));
    }
}