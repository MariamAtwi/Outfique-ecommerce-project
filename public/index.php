<?php
// Temporary landing route until the catalog team adds the storefront.
require_once __DIR__.'/../app/core/bootstrap.php';
requireGuest();
redirect('auth/login.php');
