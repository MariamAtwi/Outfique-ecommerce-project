<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
verifyCsrfToken();
require_once __DIR__.'/../../../app/modules/administration/models/ProductModel.php';

$id = (int)($_POST['id'] ?? 0);
$back = 'admin/products/index.php';
try {
    if (($_POST['action'] ?? '') === 'toggle') toggleProduct($id);
    else saveProduct($id, $_POST);
    $message = 'Product saved.';
} catch (DomainException $e) {
    $message = $e->getMessage();
    $back = $id ? "admin/products/edit.php?id=$id" : 'admin/products/create.php';
    $_SESSION['old_product'] = $_POST;
}
redirect($back, $message);