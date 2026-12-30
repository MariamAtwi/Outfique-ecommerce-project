<?php
function allProducts(): array {
    return queryDb("SELECT p.*, c.name AS category,
        (SELECT COALESCE(SUM(stock_quantity),0) FROM product_variants v
         WHERE v.product_id=p.id AND v.is_active=1) AS stock
        FROM products p JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC")->fetchAll();
}
function findProduct(int $id): ?array {
    return queryDb("SELECT * FROM products WHERE id=?", [$id])->fetch() ?: null;
}
function saveProduct(int $id, array $in): void {
    $name = trim((string)($in['name'] ?? ''));
    $description = trim((string)($in['description'] ?? ''));
    $category = (int)($in['category_id'] ?? 0);
    $base = $in['base_price'] ?? '';
    $sale = ($in['discount_price'] ?? '') === '' ? null : $in['discount_price'];

    if ($name === '' || strlen($name) > 150 || $description === '') {
        throw new DomainException('Enter a name and a description.');
    }
    if (!queryDb("SELECT 1 FROM categories WHERE id=?", [$category])->fetch()) {
        throw new DomainException('Choose a category.');
    }
    if (!is_numeric($base) || $base < 0 || $base > 99999999) {
        throw new DomainException('Enter a valid base price.');
    }
    if ($sale !== null && (!is_numeric($sale) || $sale < 0 || $sale >= $base)) {
        throw new DomainException('The discounted price must be lower than the base price.');
    }
    $values = [$category, $name, $description, $base, $sale,
        isset($in['is_featured']) ? 1 : 0, isset($in['is_active']) ? 1 : 0];

    if ($id) {
        queryDb("UPDATE products SET category_id=?, name=?, description=?, base_price=?,
            sale_price=?, is_featured=?, is_active=? WHERE id=?", [...$values, $id]);
    } else {
        $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($name)), '-').'-'.bin2hex(random_bytes(3));
        queryDb("INSERT INTO products (category_id, name, description, base_price, sale_price,
            is_featured, is_active, slug) VALUES (?,?,?,?,?,?,?,?)", [...$values, $slug]);
    }
}
function toggleProduct(int $id): void {
    queryDb("UPDATE products SET is_active = 1 - is_active WHERE id=?", [$id]);
}