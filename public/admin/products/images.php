<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
require_once __DIR__.'/../../../app/modules/administration/services/ImageService.php';
$id = (int)($_GET['id'] ?? 0);
$title = 'Product images';
require __DIR__.'/../../../app/views/components/admin_header.php';
$action = url('actions/administration/images.php');
?>
<div class="page-header"><h1>Product images</h1><a class="btn btn-secondary" href="index.php">Back</a></div>
<form class="card toolbar" method="post" enctype="multipart/form-data" action="<?= $action ?>">
  <?= csrfField() ?><input type="hidden" name="product_id" value="<?= $id ?>">
  <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required>
  <button class="btn">Upload</button>
</form>
<div class="media-grid" style="margin-top:16px">
<?php foreach (productImages($id) as $img): ?>
  <form class="card" method="post" action="<?= $action ?>">
    <?= csrfField() ?><input type="hidden" name="product_id" value="<?= $id ?>">
    <input type="hidden" name="image_id" value="<?= (int)$img['id'] ?>">
    <img src="<?= url($img['image_path']) ?>" alt="<?= escape($img['alt_text']) ?>">
    <div class="actions">
      <?php if ($img['is_primary']): ?><span class="badge badge-accent">Main</span>
      <?php else: ?><button class="btn btn-secondary btn-sm" name="action" value="primary">Set main</button><?php endif ?>
      <button class="btn btn-secondary btn-sm" name="action" value="remove">Remove</button>
    </div>
  </form>
<?php endforeach ?>
</div>
<?php require __DIR__.'/../../../app/views/components/admin_footer.php'; ?>