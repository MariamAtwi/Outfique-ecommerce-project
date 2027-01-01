<?php
namespace Orders;
$action=field($_POST,'action');
if ($action==='coupon' && field($_POST,'origin')==='checkout') {
    $target='/checkout/';
    $_SESSION['delivery']=array_intersect_key($_POST,array_flip(['full_name','phone','city','shipping_address','address_id']));
}
// Remember whether this exact coupon was already on the bag.
$code=trim((string)($_POST['code'] ?? ''));
$repeat=$action==='coupon' && $code!=='' && strcasecmp($code,(string)($_SESSION['coupon'] ?? ''))===0;

CartService::change($action,$_POST);

if ($repeat) {
    $_SESSION['order_notice']='This coupon is already applied to your order.';
} elseif ($action==='coupon' && $code!=='') {
    $_SESSION['order_notice']='Coupon applied.';
} else {
    $_SESSION['order_notice']='Your bag has been updated.';
}