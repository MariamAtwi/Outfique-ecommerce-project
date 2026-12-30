<?php
namespace Orders;
require_once dirname(__DIR__,3).'/app/modules/orders/bootstrap.php';
require_once dirname(__DIR__,3).'/app/modules/orders/listing.php';
renderOrderListing(admin: false);
