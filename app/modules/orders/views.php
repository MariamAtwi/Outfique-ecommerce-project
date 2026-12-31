<?php
namespace Orders;

function e(string|int|float|null $value): string {
    return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
}

function handle(string $action): void {
    $target='/cart/';
    try {
        verifyPost();
        require __DIR__."/actions/{$action}_actions.php";
    } catch (\DomainException $error) {
        $_SESSION['order_notice']=$error->getMessage();
    } catch (\Throwable) {
        $_SESSION['order_notice']='Unable to complete this request. Check your orders before retrying.';
    }
    header('Location: '.basePath().$target,true,303);
    exit;
}

function guard(bool $admin=false): int {
    if (empty($_SESSION['user_id'])) {
        if (!$admin) $_SESSION['return_to']='checkout/index.php';
        header('Location: '.basePath().($admin?'/admin':'/auth').'/login.php');
        exit;
    }
    return actor($admin);
}

function startPage(string $title,bool $admin=false): void {
    $base=e(basePath());
    $count=array_sum($_SESSION['bag'] ?? []);
    ?>
    <!doctype html>
    <html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?=e($title)?> | OUTFIQUE</title>
    <link rel="stylesheet" href="<?=$base?>/assets/css/orders.css">
    <script defer src="<?=$base?>/assets/js/cart.js"></script></head>
    <body class="orders"><header><nav><a class="brand" href="<?=$base?>/">OUTFIQUE</a>
    <?php if ($admin): ?><a href="<?=$base?>/admin/orders/">Order management</a>
    <?php else: ?><a href="<?=$base?>/shop/">Shop</a><a href="<?=$base?>/account/orders/">My orders</a>
    <a href="<?=$base?>/cart/">Bag (<?=$count?>)</a><?php endif ?></nav></header>
    <main><small><?=$admin?'Administration':'OUTFIQUE / Boutique'?></small><h1><?=e($title)?></h1>
    <?php if (isset($_SESSION['order_notice'])): ?>
    <p role="alert"><?=e($_SESSION['order_notice'])?></p>
    <?php unset($_SESSION['order_notice']); endif;
}

function finish(): void {
    echo '</main><footer>OUTFIQUE &nbsp; / &nbsp; Cash on delivery</footer></body></html>';
}

function postFields(): void {
    echo '<input type="hidden" name="csrf" value="'.e($_SESSION['orders_token']).'">';
}

function summary(array $q,string $currency=PricingService::CURRENCY): void {
    foreach (['subtotal'=>'Subtotal','discount'=>'Discount','shipping'=>'Shipping','total'=>'Total'] as $key=>$label) {
        $value=$q[$key] ?? $q['shipping_fee'];
        echo '<div class="row '.$key.'">'.$label.'<strong>'.($key==='discount'?'− ':'').e($currency).' '.
            e(is_int($value)?PricingService::decimal($value):$value).'</strong></div>';
    }
}

function product(array $item,bool $edit=false,string $currency=PricingService::CURRENCY): void {
    $path=$item['image_path'] ?? '';
    $qty=(int)$item['quantity'];
    $price=$item['unit_price'];
    ?>
    <article class="product">
    <?php if (preg_match('~^(?:uploads/products|assets/images)/[a-zA-Z0-9_./-]+$~D',$path) && !str_contains($path,'..')): ?>
    <img src="<?=e(basePath().'/'.$path)?>" alt="<?=e($item['product_name'])?>">
    <?php else: ?><span class="placeholder" aria-hidden="true">O</span><?php endif ?>
    <div><h4><?=e($item['product_name'])?></h4>
    <p><?=e($item['size'].' / '.$item['color'])?></p>
    <?=e($currency)?> <?=e(is_int($price)?PricingService::decimal($price):$price)?> × <?=$qty?>
    <?php if ($edit): ?>
    <form class="controls" method="post" action="<?=e(basePath())?>/actions/orders/cart.php">
    <?php postFields() ?><input type="hidden" name="variant_id" value="<?=(int)$item['variant_id']?>">
    <input aria-label="Quantity" type="number" name="quantity" min="1" max="<?=min(999,$item['stock'])?>" value="<?=$qty?>" required>
    <button class="secondary" name="action" value="update">Update</button>
    <button class="link" name="action" value="remove" formnovalidate>Remove</button></form>
    <?php endif ?></div></article>
    <?php
}

function bag(): array {
    try {
        $items=CartService::items();
        if (!$items) {
            echo '<section class="empty"><h2>Your bag is empty</h2><p>Explore the collection to find your next piece.</p>
                <a class="button" href="'.e(basePath()).'/shop/">Continue Shopping</a></section>';
            finish();
            exit;
        }
        try {
            $quote=PricingService::quote($items,$_SESSION['coupon'] ?? '');
        } catch (\DomainException $error) {
            echo '<p role="alert">'.e($error->getMessage()).' Remove the coupon to continue.</p>';
            $quote=PricingService::quote($items,'');
        }
        return [$items,$quote];
    } catch (\DomainException $error) {
        echo '<p role="alert">'.e($error->getMessage()).'</p>';
        foreach ($_SESSION['bag'] as $id=>$qty) {
            try { product(CartService::item($id,$qty),true); }
            catch (\DomainException) {
                echo '<form method="post" action="'.e(basePath()).'/actions/orders/cart.php">';
                postFields();
                echo '<input type="hidden" name="variant_id" value="'.(int)$id.'">
                    <button name="action" value="remove">Remove unavailable variant #'.(int)$id.'</button></form>';
            }
        }
        finish();
        exit;
    }
}

function coupon(): void {
    ?>
    <label>Coupon code<input name="code" maxlength="40" value="<?=e($_SESSION['coupon'] ?? '')?>"></label>
    <button class="secondary" name="action" value="coupon" formnovalidate
        formaction="<?=e(basePath())?>/actions/orders/cart.php">Apply coupon</button>
    <?php if (!empty($_SESSION['coupon'])): ?><p>Clear the code and apply to remove it.</p><?php endif;
}