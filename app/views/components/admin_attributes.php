<?php
/** @var string $type  set by sizes/index.php or colors/index.php */
$type = $type ?? 'size';
require_once __DIR__.'/../../modules/administration/models/AttributeModel.php';
$title = $type === 'size' ? 'Sizes' : 'Colors';
require __DIR__.'/admin_header.php';
$rows = allAttributes($type);
$rows[] = ['id'=>0, 'name'=>'', 'sort_order'=>0, 'hex_code'=>'#702F3E', 'is_active'=>1];
?>

<div class="page-header"><h1><?= $title ?></h1></div>
<?php if (isset($_SESSION['flash'])): ?>
<div class="alert" role="status"><?= escape($_SESSION['flash']) ?></div>
<?php unset($_SESSION['flash']); endif ?>
<section class="card">
<?php foreach ($rows as $row): ?>
  <form class="toolbar" method="post" action="<?= url('actions/administration/attributes.php') ?>">
    <?= csrfField() ?>
    <input type="hidden" name="type" value="<?= $type ?>">
    <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
    <input name="name" value="<?= escape($row['name']) ?>" placeholder="New <?= $type ?>" aria-label="Name" required>
    <?php if ($type === 'size'): ?>
      <input type="number" name="value" min="0" value="<?= (int)$row['sort_order'] ?>" aria-label="Order">
    <?php else: ?>
      <input type="color" name="value" value="<?= escape($row['hex_code']) ?>" aria-label="Color" style="flex:0 0 48px;height:40px">
    <?php endif ?>
    <button class="btn"><?= $row['id'] ? 'Save' : 'Add' ?></button>
    <?php if ($row['id']): ?>
      <button class="btn btn-secondary" name="action" value="toggle"><?= $row['is_active'] ? 'Deactivate' : 'Activate' ?></button>
    <?php endif ?>
  </form>
<?php endforeach ?>
</section>
<?php require __DIR__.'/admin_footer.php'; ?>