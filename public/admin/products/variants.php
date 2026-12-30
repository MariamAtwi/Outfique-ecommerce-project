<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
require_once __DIR__.'/../../../app/modules/administration/models/VariantModel.php';
require_once __DIR__.'/../../../app/modules/administration/models/ProductModel.php';
$product = findProduct((int)($_GET['id'] ?? 0));
if (!$product) redirect('admin/products/index.php', 'Choose a product first.');
$id = (int)$product['id'];
$action = url('actions/administration/variants.php');
$title = 'Variants';
require __DIR__.'/../../../app/views/components/admin_header.php';
?>
<div class="page-header"><h1>Variants: <?= escape($product['name']) ?></h1><a class="btn btn-secondary" href="index.php">Back</a></div>
<form class="card toolbar" method="post" action="<?= $action ?>">
  <?= csrfField() ?><input type="hidden" name="product_id" value="<?= $id ?>">
  <?php foreach (['size' => 'sizes', 'color' => 'colors'] as $type => $table): ?>
    <select name="<?= $type ?>_id" aria-label="<?= ucfirst($type) ?>" required>
      <option value="">Choose a <?= $type ?></option>
      <?php foreach (queryDb("SELECT id, name FROM $table WHERE is_active=1 ORDER BY ".($type === 'size' ? 'sort_order' : 'name'))->fetchAll() as $o): ?>
        <option value="<?= (int)$o['id'] ?>"><?= escape($o['name']) ?></option>
      <?php endforeach ?>
    </select>
  <?php endforeach ?>
  <input name="sku" maxlength="80" placeholder="SKU (optional)" aria-label="SKU">
  <input name="stock" type="number" min="0" value="0" aria-label="Stock" required>
  <button class="btn" name="action" value="add">Add variant</button>
</form>
<section class="card">
  <div class="table-wrap"><table>
    <thead><tr><th>Size</th><th>Color</th><th>SKU</th><th>Stock</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($variants = allVariants($id) as $v): ?>
      <tr>
        <td><?= escape($v['size']) ?></td><td><?= escape($v['color']) ?></td><td><?= escape($v['sku']) ?></td>
        <td><form class="actions" method="post" action="<?= $action ?>">
          <?= csrfField() ?><input type="hidden" name="product_id" value="<?= $id ?>"><input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
          <input name="stock" type="number" min="0" value="<?= (int)$v['stock_quantity'] ?>" aria-label="Stock" style="width:100px">
          <button class="btn btn-sm">Update</button></form></td>
        <td><form method="post" action="<?= $action ?>">
          <?= csrfField() ?><input type="hidden" name="product_id" value="<?= $id ?>"><input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
          <button class="btn btn-secondary btn-sm" name="action" value="toggle"><?= $v['is_active'] ? 'Deactivate' : 'Activate' ?></button></form></td>
      </tr>
    <?php endforeach ?>
    </tbody>
  </table></div>
  <p class="empty" data-empty <?= $variants ? 'hidden' : '' ?>>No variants yet.</p>
</section>
<?php require __DIR__.'/../../../app/views/components/admin_footer.php'; ?>