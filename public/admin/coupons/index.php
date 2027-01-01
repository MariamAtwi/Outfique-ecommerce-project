<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
require_once __DIR__.'/../../../app/modules/administration/models/CouponModel.php';
$coupons = allCoupons();
$title = 'Coupons';
require __DIR__.'/../../../app/views/components/admin_header.php';
?>
<div class="page-header"><h1>Coupons</h1><a class="btn" href="edit.php">+ Add coupon</a></div>
<section class="card">
  <div class="table-wrap"><table>
    <thead><tr><th>Code</th><th>Discount</th><th>Minimum order</th><th>Used</th><th>Ends</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($coupons as $c):
        $expired = strtotime($c['expires_at']) <= time();
        $status = !$c['is_active'] ? 'Inactive' : ($expired ? 'Expired' : (strtotime($c['starts_at']) > time() ? 'Scheduled' : 'Active')); ?>
      <tr>
        <td><?= escape($c['code']) ?></td>
        <td><?= $c['discount_type'] === 'percentage' ? (float)$c['discount_value'].'%' : '$'.escape($c['discount_value']) ?></td>
        <td>$<?= escape($c['minimum_order']) ?></td>
        <td><?= (int)$c['used'] ?> / <?= $c['max_uses'] === null ? '∞' : (int)$c['max_uses'] ?></td>
        <td><?= escape(date('M j, Y H:i', strtotime($c['expires_at']))) ?></td>
        <td><span class="badge <?= $status === 'Active' ? 'badge-success' : '' ?>"><?= $status ?></span></td>
        <td><div class="actions">
          <a class="btn btn-secondary btn-sm" href="edit.php?id=<?= (int)$c['id'] ?>">Edit</a>
          <form method="post" action="<?= url('actions/administration/coupons.php') ?>">
            <?= csrfField() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
            <button class="btn btn-secondary btn-sm" name="action" value="toggle"><?= $c['is_active'] ? 'Deactivate' : 'Activate' ?></button>
          </form>
        </div></td>
      </tr>
    <?php endforeach ?>
    </tbody>
  </table></div>
  <?php if (!$coupons): ?><p class="empty">No coupons yet.</p><?php endif ?>
</section>
<?php require __DIR__.'/../../../app/views/components/admin_footer.php'; ?>