<nav aria-label="Account navigation">
<a class="logo" href="<?= url('index.php') ?>">OUTFIQUE<span>Fashion · Style · You</span></a>
<div class="links">
<a href="<?= url('index.php') ?>" style="padding:8px 16px; border:1px solid #D8CBBE; border-radius:999px; background:#FFFFFF; color:#702F3E;">← Back to store</a>
<?php
$links = !isLoggedIn()
    ? ['auth/login.php'=>'Sign in','auth/register.php'=>'Register']
    : (isAdmin() ? [] : ['account/profile.php'=>'Profile','account/addresses.php'=>'Addresses','account/change-password.php'=>'Password']);
// Offer team routes once their empty placeholders have been implemented.
$public = __DIR__.'/../../../public/';
$storeLinks = ['cart/index.php'=>'Cart'];
if (isLoggedIn() && !isAdmin()) {
    $storeLinks += ['account/wishlist.php'=>'Wishlist','account/orders/index.php'=>'Orders'];
}
if (!isAdmin()) {
    foreach ($storeLinks as $route=>$caption) {
        if (is_file($public.$route) && filesize($public.$route)>0 && trim(file_get_contents($public.$route))!=='') {
            $links[$route]=$caption;
        }
    }
}
foreach ($links as $path=>$label): ?>
<a href="<?= url($path) ?>" <?= $_SERVER['SCRIPT_NAME']===url($path)?'aria-current="page"':'' ?>><?= $label ?></a>
<?php endforeach ?>
<?php if (isLoggedIn()): ?>
<form method="post" action="<?= url('auth/logout.php') ?>"><?= csrfField() ?><button>Sign out</button></form>
<?php endif ?>
</div></nav>