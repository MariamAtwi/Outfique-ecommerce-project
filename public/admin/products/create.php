<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
$title = 'Add product';
require __DIR__.'/../../../app/views/components/admin_header.php';
$product = [];
?>
<div class="page-header"><h1>Add product</h1></div>
<?php
require __DIR__.'/../../../app/views/components/admin_product_form.php';
require __DIR__.'/../../../app/views/components/admin_footer.php';