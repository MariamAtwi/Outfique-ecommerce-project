<?php
// Read-only checks for the 55-product development fixture.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../../app/modules/catalog/services/SearchService.php';

function checkCatalog(bool $pass, string $message): void
{
    if (!$pass) {
        throw new RuntimeException($message);
    }
}

db()->exec('START TRANSACTION READ ONLY');
$catalog = CatalogService::getAllProducts();
checkCatalog(count($catalog) === 55 && (int) queryDb('SELECT COUNT(*) FROM products')->fetchColumn() === 55, 'Product count');
foreach (['women'=>15, 'men'=>15, 'kids'=>15, 'accessories'=>10] as $slug => $count) {
    checkCatalog(count(CatalogService::getProductsByCategory($slug)) === $count, $slug);
    checkCatalog(count(SearchService::searchProducts($slug)) === $count, "Search $slug");
}
checkCatalog(count(CatalogService::getOffers()) === 12, 'Offers');
checkCatalog(count(CatalogService::getBestSellers()) === 12, 'Best sellers');
checkCatalog(count(SearchService::searchProducts('accessory')) === 10, 'Accessory alias');
$stock = queryDb('SELECT COUNT(*) total, COUNT(DISTINCT sku) skus,
    COUNT(DISTINCT product_id,size_id,color_id) combinations, SUM(stock_quantity) units FROM product_variants')->fetch();
foreach (['total','skus','combinations'] as $key) {
    checkCatalog((int) $stock[$key] === 496, $key);
}
$rows = queryDb('SELECT slug, id, name FROM products')->fetchAll(PDO::FETCH_UNIQUE);
$file = fopen(__DIR__ . '/../../docs/catalog-image-manifest.csv', 'r');
$keys = fgetcsv($file, 0, ',', '"', '');
$paths = [];
while ($values = fgetcsv($file, 0, ',', '"', '')) {
    $entry = array_combine($keys, $values);
    $slug = $entry['slug'];
    $row = $rows[$slug] ?? null;
    checkCatalog($row && $row['name'] === $entry['product_name'], $slug);
    $item = CatalogService::getProductById($row['id']);
    checkCatalog($item && $item['category_slug'] === $entry['category'], "Category $slug");
    $variants = CatalogService::getProductVariants($row['id']);
    checkCatalog(in_array($entry['primary_color'], array_column($variants, 'color'), true), "Color $slug");
    $path = $entry['public_relative_path'];
    checkCatalog(!isset($paths[$path]) && $path === 'assets/images/' . $entry['filename'], $path);
    checkCatalog($entry['status'] === 'complete' && $item['image'] === $path, "Photo $slug");
    $dimensions = getimagesize(__DIR__ . '/../../public/' . $path);
    checkCatalog($dimensions && $dimensions[0] === (int) $entry['width_px']
        && $dimensions[1] === (int) $entry['height_px'], "Dimensions $slug");
    $paths[$path] = true;
    unset($rows[$slug]);
}
checkCatalog(!$rows && count($paths) === 55, 'Manifest coverage');
$available = CatalogService::availableVariants($catalog);
checkCatalog(count($available) === 496, 'Expected all initial variants in stock');
foreach ([['One Size','Gold',2], ['6Y','Gold',0], ['M','Gold',0]] as [$size,$color,$expected]) {
    checkCatalog(count(CatalogService::filterProducts($catalog, $size, $color)) === $expected, "$size $color");
}
// Each requested attribute exists separately, but no available row has both.
$id = $catalog[0]['id'];
$split = [['product_id'=>$id,'size'=>'M','color'=>'Black'], ['product_id'=>$id,'size'=>'L','color'=>'Ivory']];
checkCatalog(!CatalogService::filterProducts($catalog, 'M', 'Ivory', '', 0, $split), 'Cross-variant match');
db()->rollBack();
echo '55 products, 55 manifest entries, 496 variants, ' . $stock['units'] . " units. Catalog checks passed.\n";
