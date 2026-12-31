<?php
require_once __DIR__.'/../../app/core/bootstrap.php';
requireAdmin();
require_once __DIR__.'/../../app/modules/administration/services/DashboardService.php';

$totals = dashboardTotals();
$orders = recentOrders();
$badges = ['delivered' => 'badge-success', 'processing' => 'badge-warning', 'shipped' => 'badge-accent'];

$title = 'Dashboard';
require __DIR__.'/../../app/views/components/admin_header.php';
?>
<div class="page-header"><h1>Dashboard</h1></div>
<div class="stack">
  <div class="stats">
    <div class="card stat"><strong><?= (int)$totals['products'] ?></strong>Total products</div>
    <div class="card stat"><strong><?= (int)$totals['customers'] ?></strong>Total customers</div>
    <div class="card stat"><strong><?= (int)$totals['orders'] ?></strong>Total orders</div>
    <div class="card stat"><strong><?= money($totals['revenue']) ?></strong>Total revenue</div>
  </div>
  <section class="card">
    <h2>Recent orders</h2>
    <div class="table-wrap"><table>
      <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><a href="<?= escape(url('admin/orders/details.php?id='.(int)$o['id'])) ?>">#<?= (int)$o['id'] ?></a></td>
          <td><?= escape($o['full_name']) ?></td>
          <td><?= escape(date('M j, Y', strtotime($o['created_at']))) ?></td>
          <td><?= money($o['total']) ?></td>
          <td><span class="badge <?= $badges[$o['status']] ?? '' ?>"><?= escape(ucfirst($o['status'])) ?></span></td>
        </tr>
      <?php endforeach ?>
      </tbody>
    </table></div>
    <?php if (!$orders): ?><p class="empty">No orders yet.</p><?php endif ?>
  </section>
</div>
<?php require __DIR__.'/../../app/views/components/admin_footer.php'; ?>