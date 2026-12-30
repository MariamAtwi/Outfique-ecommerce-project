<?php
namespace Orders;
$action=field($_POST,'action');
if ($action==='coupon' && field($_POST,'origin')==='checkout') {
    $target='/checkout/';
    $_SESSION['delivery']=array_intersect_key($_POST,array_flip(['full_name','phone','city','shipping_address','address_id']));
}
CartService::change($action,$_POST);
$_SESSION['order_notice']='Your bag has been updated.';
