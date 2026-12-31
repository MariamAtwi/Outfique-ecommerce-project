<?php
namespace Orders;

function renderOrderDetails(bool $admin, bool $success = false): void {
    guard($admin);
    $id=positive($_GET['id'] ?? null);
    ['order'=>$order,'items'=>$items,'history'=>$history]=OrderService::details($id,$admin);
    $options=OrderStatusService::options($order['status'],$admin);
    startPage($success?'✓ Thank you for your order':"Order #$id",$admin);
    ?>
    <div class="columns"><section>
    <h2>Order #<?=$id?></h2><p><?=e($order['created_at'])?> · <span class="badge"><?=e(ucfirst($order['status']))?></span></p>
    <?php foreach ($items as $item) product($item,false,$order['currency']); ?>
    <h3>Order tracking</h3>
    <ol><?php foreach ($history as $event): ?>
    <li><strong><?=e(ucfirst($event['new_status']))?></strong> · <?=e($event['created_at'])?>
    <?=$admin?' · User #'.(int)$event['changed_by']:''?></li>
    <?php endforeach ?></ol>
    <?php if ($options && !$success): ?>
    <form method="post" action="<?=e(basePath())?>/actions/orders/status.php">
    <?php postFields() ?><input type="hidden" name="id" value="<?=$id?>">
    <?php if ($admin): ?>
    <input type="hidden" name="mode" value="admin">
    <label>Next status<select name="status">
    <?php foreach ($options as $next): ?><option value="<?=$next?>"><?=ucfirst($next)?></option><?php endforeach ?>
    </select></label><button>Update status</button>
    <?php else: ?><button class="secondary" name="status" value="cancelled">Cancel order</button><?php endif ?>
    </form><?php endif ?></section>
    <aside><h3>Delivery</h3>
    <?=e($order['full_name'])?><br><?=e($order['phone'])?><p><?=e($order['shipping_address'].', '.$order['city'])?></p>
    <h3>Order summary</h3>
    <p><?=$order['payment_method']==='card'?'Credit/Debit Card (simulated)':'Cash on Delivery'?> · <?=e(ucfirst($order['payment_status']))?></p>
    <?php summary($order,$order['currency']); ?>
    <?php if ($success): ?>
    <a class="button" href="<?=e(basePath())?>/account/orders/details.php?id=<?=$id?>">View Order</a>
    <a class="button secondary" href="<?=e(basePath())?>/shop/">Continue Shopping</a>
    <?php else: ?><a href="./">All orders</a><?php endif ?></aside></div>
    <?php finish($admin);
}
