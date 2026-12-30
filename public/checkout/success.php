<?php
namespace Orders;
require_once dirname(__DIR__,2).'/app/modules/orders/bootstrap.php';
$admin=false;
$user=guard();
$success=true;
require dirname(__DIR__,2).'/app/modules/orders/details.php';
