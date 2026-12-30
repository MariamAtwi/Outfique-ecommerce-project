<?php
namespace Orders;
require_once dirname(__DIR__,3).'/app/modules/orders/bootstrap.php';
$admin=false;
$user=guard($admin);
$success=false;
require dirname(__DIR__,3).'/app/modules/orders/details.php';
