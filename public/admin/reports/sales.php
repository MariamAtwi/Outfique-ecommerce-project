<?php
require_once __DIR__.'/../../../app/core/bootstrap.php';
requireAdmin();
require_once __DIR__.'/../../../app/modules/administration/services/DashboardService.php';

$from = reportDate($_GET['from'] ?? '');
$to = reportDate($_GET['to'] ?? '');
$report = salesReport($from, $to);
$summary = $report['summary'];
$best = max(array_merge([1], array_map('floatval', array_column($report['days'], 'revenue'))));

$title = 'Sales reports';
require __DIR__.'/../../../app/views/components/admin_header.php';
?>
<div class="page-header"><h1>Sales reports</h1><span class="muted">Delivered orders only</span></div>
<div class="stack">
  <form class="card toolbar" method="get" data-range>
    <label class="field">From<input type="date" name="from" value="<?= escape($from) ?>"></label>
    <label class="field">To<input type="date" name="to" value="<?= escape($to) ?>"></label>
    <button class="btn">Show report</button>
    <a class="btn btn-secondary" href="sales.php">Clear</a>
  </form>
  <div class="stats">
    <div class="card stat"><strong><?= money($summary['revenue']) ?></strong>Total revenue</div>
    <div class="card stat"><strong><?= (int)$summary['orders'] ?></strong>Total orders</div>
    <div class="card stat"><strong><?= money($summary['average']) ?></strong>Average order value</div>
    <div class="card stat"><strong><?= (int)$summary['items'] ?></strong>Items sold</div>
  </div>
  <section class="card">
    <h2>Sales over time</h2>
    <?php if ($report['days']): ?>
    <div class="table-wrap"><table>
      <thead><tr><th>Date</th><th>Orders</th><th>Revenue</th><th style="width:50%"></th></tr></thead>
      <tbody>
      <?php foreach ($report['days'] as $d): ?>
        <tr>
          <td><?= escape(date('M j, Y', strtotime($d['day']))) ?></td>
          <td><?= (int)$d['orders'] ?></td>
          <td><?= money($d['revenue']) ?></td>
          <td><div aria-hidden="true" style="height:8px;border-radius:4px;background:var(--burgundy);width:<?= round($d['revenue'] / $best * 100) ?>%"></div></td>
        </tr>
      <?php endforeach ?>
      </tbody>
    </table></div>
    <?php else: ?><p class="empty">No sales data for this period.</p><?php endif ?>
  </section>
  <div class="split">
    <section class="card">
      <h2>Best-selling products</h2>
      <div class="table-wrap"><table>
        <thead><tr><th>Product</th><th>Units sold</th><th>Item sales</th></tr></thead>
        <tbody>
        <?php foreach ($report['products'] as $p): ?>
          <tr><td><?= escape($p['name']) ?></td><td><?= (int)$p['units'] ?></td><td><?= money($p['revenue']) ?></td></tr>
        <?php endforeach ?>
        </tbody>
      </table></div>
      <?php if (!$report['products']): ?><p class="empty">No products sold in this period.</p><?php endif ?>
    </section>
    <section class="card">
      <h2>Sales by category</h2>
      <div class="table-wrap"><table>
        <thead><tr><th>Category</th><th>Item sales</th></tr></thead>
        <tbody>
        <?php foreach ($report['categories'] as $c): ?>
          <tr><td><?= escape($c['name']) ?></td><td><?= money($c['revenue']) ?></td></tr>
        <?php endforeach ?>
        </tbody>
      </table></div>
      <?php if (!$report['categories']): ?><p class="empty">No category sales yet.</p><?php endif ?>
    </section>
  </div>
</div>
<?php require __DIR__.'/../../../app/views/components/admin_footer.php'; ?>