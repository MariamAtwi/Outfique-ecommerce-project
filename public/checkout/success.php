<?php
namespace Orders;
require_once dirname(__DIR__,2).'/app/modules/orders/bootstrap.php';
require_once dirname(__DIR__,2).'/app/modules/orders/details.php';
renderOrderDetails(admin: false, success: true);
