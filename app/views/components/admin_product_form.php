<?php
/** @var array $product */
require_once __DIR__.'/../../modules/administration/models/CategoryModel.php';
if (isset($_SESSION['old_product'])) {
    $old = $_SESSION['old_product'];
    $product = array_merge($product, $old, [
        'sale_price' => $old['discount_price'] ?? '',
        'is_active' => isset($old['is_active']), 'is_featured' => isset($old['is_featured'])]);
    unset($_SESSION['old_product']);
}
?>
<form class="card form-grid" method="post" data-product action="<?= url('actions/administration/products.php') ?>">
  <?= csrfField() ?>
  <input type="hidden" name="id" value="<?= (int)($product['id'] ?? 0) ?>">
  <label class="field full">Product name<input name="name" maxlength="150" required value="<?= escape($product['name'] ?? '') ?>"></label>
  <label class="field full">Description<textarea name="description" required><?= escape($product['description'] ?? '') ?></textarea></label>
  <label class="field full">Category
    <select name="category_id" required>
      <option value="">Choose a category</option>
      <?php foreach (allCategories() as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= $c['id'] == ($product['category_id'] ?? 0) ? 'selected' : '' ?>>
          <?= escape(($c['parent_name'] ? $c['parent_name'].' / ' : '').$c['name']) ?></option>
      <?php endforeach ?>
    </select>
  </label>
  <label class="field">Base price ($)<input name="base_price" type="number" min="0" step="0.01" required value="<?= escape($product['base_price'] ?? '') ?>"></label>
  <label class="field">Discounted price ($)<input name="discount_price" type="number" min="0" step="0.01" value="<?= escape($product['sale_price'] ?? '') ?>"></label>
  <label><input type="checkbox" name="is_featured" <?= !empty($product['is_featured']) ? 'checked' : '' ?>> Featured</label>
  <label><input type="checkbox" name="is_active" <?= ($product['is_active'] ?? 1) ? 'checked' : '' ?>> Active</label>
  <div class="actions full"><button class="btn">Save product</button>
    <a class="btn btn-secondary" href="<?= url('admin/products/index.php') ?>">Cancel</a></div>
</form>