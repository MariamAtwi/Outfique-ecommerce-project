<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
require_once __DIR__.'/../../../app/modules/administration/models/CouponModel.php';
$id = (int)($_GET['id'] ?? 0);
$coupon = $id ? findCoupon($id) : ['starts_at' => date('Y-m-d H:i'), 'expires_at' => date('Y-m-d H:i', strtotime('+30 days')), 'is_active' => 1];
if (!$coupon) redirect('admin/coupons/index.php', 'Coupon not found.');
if (isset($_SESSION['old_coupon'])) {
    $coupon = array_merge($coupon, $_SESSION['old_coupon'], ['is_active' => isset($_SESSION['old_coupon']['is_active'])]);
    unset($_SESSION['old_coupon']);
}
$date = fn($value) => strtotime((string)$value) ? date('Y-m-d\TH:i', strtotime((string)$value)) : '';
$title = $id ? 'Edit coupon' : 'Add coupon';
require __DIR__.'/../../../app/views/components/admin_header.php';
?>
<div class="page-header"><h1><?= $title ?></h1></div>
<form class="card form-grid" method="post" action="<?= url('actions/administration/coupons.php') ?>">
  <?= csrfField() ?><input type="hidden" name="id" value="<?= $id ?>">
  <label class="field">Code<input name="code" maxlength="40" required value="<?= escape($coupon['code'] ?? '') ?>"></label>
  <label class="field">Discount type<select name="discount_type">
    <option value="percentage">Percentage (%)</option>
    <option value="fixed" <?= ($coupon['discount_type'] ?? '') === 'fixed' ? 'selected' : '' ?>>Fixed amount ($)</option>
  </select></label>
  <label class="field">Discount value<input name="discount_value" type="number" min="0.01" step="0.01" required value="<?= escape($coupon['discount_value'] ?? '') ?>"></label>
  <label class="field">Minimum order ($)<input name="minimum_order" type="number" min="0" step="0.01" value="<?= escape($coupon['minimum_order'] ?? '0') ?>"></label>
  <label class="field">Starts<input name="starts_at" type="datetime-local" required value="<?= $date($coupon['starts_at']) ?>"></label>
  <label class="field">Ends<input name="expires_at" type="datetime-local" required value="<?= $date($coupon['expires_at']) ?>"></label>
  <label class="field">Maximum uses (empty = no limit)<input name="max_uses" type="number" min="1" value="<?= escape($coupon['max_uses'] ?? '') ?>"></label>
  <label class="full"><input type="checkbox" name="is_active" <?= !empty($coupon['is_active']) ? 'checked' : '' ?>> Active</label>
  <div class="actions full"><button class="btn">Save coupon</button><a class="btn btn-secondary" href="index.php">Cancel</a></div>
</form>
<?php require __DIR__.'/../../../app/views/components/admin_footer.php'; ?>