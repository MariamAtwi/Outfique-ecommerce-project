<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
require_once __DIR__.'/../../../app/modules/administration/models/VariantModel.php';
$variants = allVariants();
$title = 'Inventory';
require __DIR__.'/../../../app/views/components/admin_header.php';
?>
<div class="page-header"><h1>Inventory</h1></div>
<section class="card">
  <div class="toolbar" data-filter="#list">
    <input type="search" data-key="search" placeholder="Search product or SKU…" aria-label="Search">
    <select data-key="stock" aria-label="Stock"><option value="">All stock levels</option>
      <option value="in">In stock</option><option value="out">Out of stock</option></select>
  </div>
  <div class="table-wrap"><table id="list">
    <thead><tr><th>Product</th><th>Size</th><th>Color</th><th>SKU</th><th>Quantity</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($variants as $v): $in = $v['stock_quantity'] > 0; ?>
      <tr data-stock="<?= $in ? 'in' : 'out' ?>">
        <td><?= escape($v['product']) ?></td><td><?= escape($v['size']) ?></td><td><?= escape($v['color']) ?></td><td><?= escape($v['sku']) ?></td>
        <td><form class="actions" method="post" action="<?= url('actions/administration/variants.php') ?>">
          <?= csrfField() ?><input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
          <input name="stock" type="number" min="0" value="<?= (int)$v['stock_quantity'] ?>" aria-label="Quantity" style="width:100px">
          <button class="btn btn-sm">Update</button></form></td>
        <td><span class="badge <?= $in ? 'badge-success' : '' ?>"><?= $in ? 'In stock' : 'Out of stock' ?></span></td>
      </tr>
    <?php endforeach ?>
    </tbody>
  </table></div>
  <p class="empty" data-empty <?= $variants ? 'hidden' : '' ?>>No stock records yet.</p>
</section>
<?php require __DIR__.'/../../../app/views/components/admin_footer.php'; ?>