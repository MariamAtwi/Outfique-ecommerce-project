<?php
namespace Orders;

function renderOrderListing(bool $admin): void {
    $user = guard($admin);
    $page=max(1,min(1000000,(int)($_GET['page'] ?? 1)));
    $search=field($_GET,'q');
    $status=field($_GET,'status');
    $rows=OrderModel::listing($user,$admin,$search,$status,$page);
    startPage($admin?'Manage orders':'My orders',$admin);
    if ($admin): ?>
    <form class="controls">
    <label>Search orders<input name="q" value="<?=e($search)?>" placeholder="Number, customer or phone"></label>
    <label>Status<select name="status"><option value="">All statuses</option>
    <?php foreach (array_keys(OrderStatusService::NEXT) as $key): ?>
    <option value="<?=$key?>" <?=$key===$status?'selected':''?>><?=ucfirst($key)?></option>
    <?php endforeach ?></select></label><button>Search</button></form>
    <?php endif;
    if (!$rows): ?><section class="empty"><h2>No orders found</h2>
    <?php if (!$admin): ?><a href="<?=e(basePath())?>/shop/">Continue Shopping</a><?php endif ?></section>
    <?php else: ?>
    <section><table><thead><tr><th>Order</th><th>Date</th><th>Status</th><th>Total</th><th>Details</th></tr></thead>
    <tbody><?php foreach (array_slice($rows,0,10) as $row): ?>
    <tr><td>#<?=$row['id']?> <?=$admin?e($row['full_name']):''?></td>
    <td><?=e(substr($row['created_at'],0,10))?></td>
    <td><span class="badge"><?=e(ucfirst($row['status']))?></span></td>
    <td><?=e($row['currency'].' '.$row['total'])?></td>
    <td><a href="details.php?id=<?=$row['id']?>">View Details</a></td></tr>
    <?php endforeach ?></tbody></table></section>
    <?php endif ?>
    <div class="row">Page <?=$page?>
    <?php foreach ([-1=>'Previous',1=>'Next'] as $step=>$label):
    if ($step<0?$page>1:count($rows)>10): ?>
    <a href="?<?=e(http_build_query(['page'=>$page+$step,'q'=>$search,'status'=>$status]))?>"><?=$label?></a>
    <?php endif; endforeach ?></div>
    <?php finish($admin);
}
