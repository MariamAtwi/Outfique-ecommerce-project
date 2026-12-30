<?php
namespace Orders;
require_once dirname(__DIR__,2).'/app/modules/orders/bootstrap.php';
startPage('Your Shopping Bag');
if (isset($_GET['product_id'])) {
    $variants=CartService::variants(positive($_GET['product_id']));
    if ($variants) {
        product(CartService::item($variants[0]['id'],1));
        ?>
        <form class="controls" action="<?=e(basePath())?>/actions/orders/cart.php" method="post">
        <?php postFields() ?>
        <label>Size / Color<select name="variant_id">
        <?php foreach ($variants as $v): ?><option value="<?=$v['id']?>"><?=e($v['size'].' / '.$v['color'])?></option><?php endforeach ?>
        </select></label>
        <label>Quantity<input type="number" name="quantity" value="1" min="1" required></label>
        <button name="action" value="add">Add to bag</button></form>
        <?php
    } else echo '<p>Currently unavailable.</p>';
}
[$items,$quote]=bag();
?>
<div class="columns"><section><h2>Items (<?=array_sum($_SESSION['bag'])?>)</h2>
<?php foreach ($items as $item) product($item,true); ?>
<form class="row" method="post" action="<?=e(basePath())?>/actions/orders/cart.php">
<?php postFields() ?><a href="<?=e(basePath())?>/shop/">Continue Shopping</a>
<button class="link" name="action" value="clear">Clear bag</button></form></section>
<aside><h3>Order summary</h3>
<form method="post" action="<?=e(basePath())?>/actions/orders/cart.php"><?php postFields(); coupon(); ?></form>
<?php summary($quote) ?>
<a class="button" href="<?=e(basePath())?>/checkout/">Proceed to Checkout</a></aside></div>
<?php finish();
