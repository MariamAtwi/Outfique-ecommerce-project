<?php
namespace Orders;
$admin=field($_POST,'mode')==='admin';
$id=positive($_POST['id'] ?? null);
$target=($admin?'/admin':'/account').'/orders/details.php?id='.$id;
OrderStatusService::change($id,field($_POST,'status'),$admin);
$_SESSION['order_notice']='Order updated.';
