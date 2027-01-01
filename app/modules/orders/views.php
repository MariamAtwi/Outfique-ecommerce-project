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
    $components=__DIR__.'/../../views/components';
    $baseUrl=basePath();
    $pageTitle=$title.' | OUTFIQUE';
    if ($admin) {
        require $components.'/admin_header.php';
    } else {
        require $components.'/storefront_header.php';
        require $components.'/storefront_navbar.php';
    }
    ?>
    <link rel="stylesheet" href="<?=e($baseUrl)?>/assets/css/orders.css">
    <script defer src="<?=e($baseUrl)?>/assets/js/cart.js?v=<?=hash_file('sha256',__DIR__.'/../../../public/assets/js/cart.js')?>"></script>
    <div class="orders">
    <?php if (!$admin): ?>
    <nav aria-label="Shopping and orders">
        <a href="<?=e($baseUrl)?>/shop/">Shop</a>
        <a href="<?=e($baseUrl)?>/account/orders/">My orders</a>
        <a href="<?=e($baseUrl)?>/cart/">Bag (<?=array_sum($_SESSION['bag'] ?? [])?>)</a>
    </nav>
    <?php endif ?>
    <<?=$admin?'div':'main'?> class="order-content"><small><?=$admin?'Administration':'OUTFIQUE / Boutique'?></small><h1><?=e($title)?></h1>
    <?php if (isset($_SESSION['order_notice'])): ?>
    <dialog open aria-labelledby="popup-text" style="position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); margin:0; z-index:100; width:min(360px,calc(100vw - 32px)); padding:32px 24px; border:1px solid #D8CBBE; border-top:4px solid #702F3E; border-radius:8px; background:#FFFFFF; color:#1C1C1C; text-align:center; box-shadow:0 0 0 100vmax rgba(28,28,28,.4), 0 12px 32px rgba(28,28,28,.25);">
        <p id="popup-text" style="margin:0 0 24px; font-size:16px; line-height:24px;"><?=e($_SESSION['order_notice'])?></p>
        <form method="dialog">
            <button autofocus style="min-width:120px; padding:10px 24px; border:0; border-radius:6px; background:#702F3E; color:#FFFFFF; cursor:pointer;">OK</button>
        </form>
    </dialog>
    <?php unset($_SESSION['order_notice']); endif;
}

function finish(bool $admin=false): void {
    echo $admin ? '</div></div>' : '</main></div>';
    $baseUrl=basePath();
    require __DIR__.'/../../views/components/'.($admin?'admin':'storefront').'_footer.php';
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