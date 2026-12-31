<?php
namespace Orders;
require_once dirname(__DIR__,2).'/app/modules/orders/bootstrap.php';
$user=guard();
$addresses=CheckoutService::addresses($user);
$old=$_SESSION['delivery'] ?? [];
startPage('Checkout');
[$items,$quote]=bag();
$key=CheckoutService::review($items,$quote);
$tests=CheckoutService::simulation($key);
?>
<form class="columns" method="post" action="<?=e(basePath())?>/actions/orders/checkout.php">
<section><?php postFields() ?>
<input type="hidden" name="origin" value="checkout">
<input type="hidden" name="checkout_key" value="<?=$key?>">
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
<h3>Payment method</h3>
<label><input type="radio" checked name="payment" value="cash_on_delivery"> Cash on Delivery</label>
<p id="cash-note">Pay the courier when your order arrives.</p>
<label><input type="radio" name="payment" value="card" disabled aria-controls="card-fields"> Credit/Debit Card <span class="badge">Simulation</span></label>
<noscript>Enable JavaScript to use test cards.</noscript>
<fieldset id="card-fields" hidden disabled>
    <legend>Simulated payment</legend>
    <p>Test cards only. Never enter real payment details. No money will be charged.</p>
    <div class="test-cards">
        <button type="button" data-test="visa">Visa</button>
        <button type="button" data-test="mastercard">Mastercard</button>
        <button type="button" data-test="decline">Test decline</button>
    </div>
    <p id="test-note" aria-live="polite">Choose a test card above to fill the sample details.</p>
    <!-- Intentionally unnamed. Only the opaque scenario token can be submitted. -->
    <label>Cardholder name<input id="test-holder" autocomplete="off" maxlength="40" required></label>
    <label>Card number<input id="test-number" inputmode="numeric" autocomplete="off" maxlength="19" placeholder="0000 0000 0000 0000" required></label>
    <div class="card-pair">
        <label>Expiration (MM/YY)<input id="test-expiry" inputmode="numeric" autocomplete="off" maxlength="5" placeholder="MM/YY" required></label>
        <label>CVV/CVC<input id="test-security" type="password" inputmode="numeric" autocomplete="off" maxlength="3" required></label>
    </div>
</fieldset>
<input type="hidden" name="simulation" disabled
    data-visa="<?=$tests['visa']?>" data-mastercard="<?=$tests['mastercard']?>" data-decline="<?=$tests['decline']?>">
</section>
<aside><h3>Order summary</h3>
<?php foreach ($items as $item) product($item); coupon(); summary($quote); ?>
<button <?=!empty($_SESSION['coupon']) && !$quote['coupon']?'disabled':''?>>Place Order</button></aside></form>
<?php finish();
