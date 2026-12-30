<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
require_once __DIR__.'/../../../app/modules/administration/models/ProductModel.php';
$product = findProduct((int)($_GET['id'] ?? 0));
if (!$product) redirect('admin/products/index.php', 'Product not found.');
$title = 'Edit product';
require __DIR__.'/../../../app/views/components/admin_header.php';
?>
<div class="page-header"><h1>Edit product</h1></div>
<?php
require __DIR__.'/../../../app/views/components/admin_product_form.php';
require __DIR__.'/../../../app/views/components/admin_footer.php';