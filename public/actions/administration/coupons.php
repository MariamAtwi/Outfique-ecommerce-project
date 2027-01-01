<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
verifyCsrfToken();
require_once __DIR__.'/../../../app/modules/administration/models/CouponModel.php';

$id = (int)($_POST['id'] ?? 0);
$back = 'admin/coupons/index.php';
try {
    if (($_POST['action'] ?? '') === 'toggle') toggleCoupon($id);
    else saveCoupon($id, $_POST);
    $message = 'Coupon saved.';
} catch (DomainException $e) {
    $message = $e->getMessage();
    $back = 'admin/coupons/edit.php'.($id ? "?id=$id" : '');
    $_SESSION['old_coupon'] = $_POST;
}
redirect($back, $message);