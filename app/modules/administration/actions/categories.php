<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
verifyCsrfToken();
try {
    $message = require __DIR__.'/../../../app/modules/administration/actions/category_actions.php';
} catch (DomainException $e) {
    $message = $e->getMessage();
}
redirect('admin/categories/index.php', $message);