<?php
namespace Orders;
$target='/checkout/';
actor();
$_SESSION['delivery']=array_intersect_key($_POST,array_flip(['full_name','phone','city','shipping_address','address_id']));
$id=CheckoutService::place($_POST);
$target='/checkout/success.php?id='.$id;
