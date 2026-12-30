<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
require_once __DIR__.'/../../../app/modules/administration/models/CategoryModel.php';
$categories = allCategories();
$action = url('actions/administration/categories.php');
$title = 'Categories';
require __DIR__.'/../../../app/views/components/admin_header.php';
?>
<div class="page-header"><h1>Categories</h1></div>

<?php if (isset($_SESSION['flash'])): ?>
<div class="alert" role="status"><?= escape($_SESSION['flash']) ?><button type="button" data-dismiss aria-label="Dismiss">×</button></div>
<?php unset($_SESSION['flash']); endif ?>

<div class="split">
  <section class="card">
    <div class="table-wrap"><table>
      <thead><tr><th>Name</th><th>Parent</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($categories as $c): ?>
        <tr>
          <td><?= escape($c['name']) ?></td>
          <td><?= escape($c['parent_name'] ?? '—') ?></td>
          <td><span class="badge <?= $c['is_active'] ? 'badge-success' : '' ?>"><?= $c['is_active'] ? 'Active' : 'Inactive' ?></span></td>
          <td><div class="actions">
            <button type="button" class="btn btn-secondary btn-sm" data-edit
              data-id="<?= (int)$c['id'] ?>" data-name="<?= escape($c['name']) ?>"
              data-parent="<?= escape($c['parent_id']) ?>" data-active="<?= (int)$c['is_active'] ?>">Edit</button>
            <form method="post" action="<?= $action ?>">
              <?= csrfField() ?>
              <input type="hidden" name="action" value="toggle">
              <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
              <button class="btn btn-secondary btn-sm"><?= $c['is_active'] ? 'Deactivate' : 'Activate' ?></button>
            </form>
          </div></td>
        </tr>
      <?php endforeach ?>
      </tbody>
    </table></div>
    <p class="empty" data-empty <?= $categories ? 'hidden' : '' ?>>No categories yet.</p>
  </section>

  <form class="card stack" method="post" action="<?= $action ?>" data-category-form>
    <h2>Add category</h2>
    <?= csrfField() ?>
    <input type="hidden" name="id">
    <label class="field">Name<input name="name" maxlength="100" required></label>
    <label class="field">Parent category
      <select name="parent_id">
        <option value="">None (top level)</option>
        <?php foreach ($categories as $c): if (!$c['parent_id']): ?>
          <option value="<?= (int)$c['id'] ?>"><?= escape($c['name']) ?></option>
        <?php endif; endforeach ?>
      </select>
    </label>
    <label><input type="checkbox" name="is_active" value="1" checked> Active</label>
    <div class="actions">
      <button class="btn">Save category</button>
      <button type="reset" class="btn btn-secondary">Clear</button>
    </div>
  </form>
</div>
<?php require __DIR__.'/../../../app/views/components/admin_footer.php'; ?>