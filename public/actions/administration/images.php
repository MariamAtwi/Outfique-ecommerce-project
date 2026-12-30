<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
verifyCsrfToken();
require_once __DIR__.'/../../../app/modules/administration/services/ImageService.php';

$productId = (int)($_POST['product_id'] ?? 0);
$imageId = (int)($_POST['image_id'] ?? 0);
try {
    switch ($_POST['action'] ?? '') {
        case 'primary': setPrimaryImage($productId, $imageId); break;
        case 'remove': removeImage($productId, $imageId); break;
        default: addImage($productId, $_FILES['image'] ?? []);
    }
    $message = 'Images updated.';
} catch (DomainException $e) {
    $message = $e->getMessage();
}
redirect("admin/products/images.php?id=$productId", $message);