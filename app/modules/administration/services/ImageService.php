<?php
function productImages(int $productId): array {
    return queryDb("SELECT * FROM product_images WHERE product_id=? ORDER BY is_primary DESC, id", [$productId])->fetchAll();
}
function addImage(int $productId, array $file): void {
    $product = queryDb("SELECT name FROM products WHERE id=?", [$productId])->fetch();
    if (!$product) throw new DomainException('Product not found.');
    if (($file['error'] ?? 1) !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        throw new DomainException('Choose an image of up to 2 MB.');
    }
    $types = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($types[$mime]) || !getimagesize($file['tmp_name'])) {
        throw new DomainException('Only JPG, PNG and WEBP images are allowed.');
    }
    $path = 'uploads/products/'.bin2hex(random_bytes(12)).'.'.$types[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__.'/../../../../public/'.$path)) {
        throw new DomainException('The image could not be saved.');
    }
    $primary = productImages($productId) ? 0 : 1;
    queryDb("INSERT INTO product_images (product_id, image_path, alt_text, is_primary) VALUES (?,?,?,?)",
        [$productId, $path, $product['name'], $primary]);
}
function setPrimaryImage(int $productId, int $imageId): void {
    queryDb("UPDATE product_images SET is_primary = (id = ?) WHERE product_id=?", [$imageId, $productId]);
}
function removeImage(int $productId, int $imageId): void {
    $image = queryDb("SELECT * FROM product_images WHERE id=? AND product_id=?", [$imageId, $productId])->fetch();
    if (!$image) return;
    queryDb("DELETE FROM product_images WHERE id=?", [$imageId]);
    $file = __DIR__.'/../../../../public/'.$image['image_path'];
    if (is_file($file)) unlink($file);
    $next = productImages($productId);
    if ($image['is_primary'] && $next) setPrimaryImage($productId, (int)$next[0]['id']);
}