<?php
function allVariants(int $productId = 0): array {
    return queryDb("SELECT v.*, p.name AS product, s.name AS size, c.name AS color
        FROM product_variants v
        JOIN products p ON p.id = v.product_id
        JOIN sizes s ON s.id = v.size_id
        JOIN colors c ON c.id = v.color_id"
        .($productId ? " WHERE v.product_id = ?" : "")
        ." ORDER BY p.name, s.sort_order, c.name", $productId ? [$productId] : [])->fetchAll();
}
function addVariant(int $productId, int $sizeId, int $colorId, string $sku, $stock): void {
    $exists = queryDb("SELECT 1 FROM products p, sizes s, colors c WHERE p.id=? AND s.id=? AND c.id=?",
        [$productId, $sizeId, $colorId])->fetch();
    if (!$exists) throw new DomainException('Choose a size and a color.');
    $sku = $sku !== '' ? $sku : "P$productId-S$sizeId-C$colorId";
    if (strlen($sku) > 80) throw new DomainException('The SKU is too long.');
    try {
        queryDb("INSERT INTO product_variants (product_id, size_id, color_id, sku, stock_quantity) VALUES (?,?,?,?,?)",
            [$productId, $sizeId, $colorId, $sku, validStock($stock)]);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') throw new DomainException('That size and color, or that SKU, already exists.');
        throw $e;
    }
}
function validStock($stock): int {
    $value = filter_var($stock, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1000000]]);
    if ($value === false) throw new DomainException('Stock must be a whole number, 0 or more.');
    return $value;
}
function setStock(int $variantId, $stock): void {
    queryDb("UPDATE product_variants SET stock_quantity=? WHERE id=?", [validStock($stock), $variantId]);
}
function toggleVariant(int $variantId): void {
    queryDb("UPDATE product_variants SET is_active = 1 - is_active WHERE id=?", [$variantId]);
}