<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
verifyCsrfToken();
require_once __DIR__.'/../../../app/modules/administration/models/VariantModel.php';

$productId = (int)($_POST['product_id'] ?? 0);
$id = (int)($_POST['id'] ?? 0);
try {
    switch ($_POST['action'] ?? '') {
        case 'add':
            addVariant($productId, (int)($_POST['size_id'] ?? 0), (int)($_POST['color_id'] ?? 0),
                trim((string)($_POST['sku'] ?? '')), $_POST['stock'] ?? '');
            break;
        case 'toggle': toggleVariant($id); break;
        default: setStock($id, $_POST['stock'] ?? '');
    }
    $message = 'Saved.';
} catch (DomainException $e) {
    $message = $e->getMessage();
}
redirect($productId ? "admin/products/variants.php?id=$productId" : 'admin/inventory/index.php', $message);