<?php
namespace Orders;
require_once dirname(__DIR__,2).'/app/modules/orders/bootstrap.php';
$user=guard();
$addresses=CheckoutService::addresses($user);
$old=$_SESSION['delivery'] ?? [];
startPage('Checkout');
[$items,$quote]=bag();
?>
<form class="columns" method="post" action="<?=e(basePath())?>/actions/orders/checkout.php">
<section><?php postFields() ?>
<input type="hidden" name="origin" value="checkout">
<input type="hidden" name="checkout_key" value="<?=CheckoutService::review($items,$quote)?>">
<?php if ($addresses): ?>
<label>Delivery address<select name="address_id"><option value="">Enter a new address</option>
<?php foreach ($addresses as $a): ?>
<option value="<?=$a['id']?>" <?=field($old,'address_id')==(string)$a['id']?'selected':''?>><?=e($a['city'].' / '.$a['shipping_address'])?></option>
<?php endforeach ?></select></label><?php endif ?>
<div id="delivery"><h2>Contact information</h2>
<?php foreach (['full_name'=>'Full name','phone'=>'Phone number','city'=>'City','shipping_address'=>'Street, building and floor'] as $key=>$label):
if ($key==='city') echo '<h2>Shipping address</h2>'; ?>
<label><?=e($label)?><input name="<?=$key?>" type="<?=$key==='phone'?'tel':'text'?>" value="<?=e(field($old,$key))?>" <?=$addresses?'':'required'?>></label>
<?php endforeach ?></div>
<h3>Standard delivery</h3><label><input type="radio" checked name="payment" value="cash_on_delivery"> Cash on Delivery</label>
<p>Pay the courier when your order arrives.</p></section>
<aside><h3>Order summary</h3>
<?php foreach ($items as $item) product($item); coupon(); summary($quote); ?>
<button <?=!empty($_SESSION['coupon']) && !$quote['coupon']?'disabled':''?>>Place Order</button></aside></form>
<?php finish();
