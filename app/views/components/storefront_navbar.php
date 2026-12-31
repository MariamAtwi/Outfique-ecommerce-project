<?php
$baseUrl = $baseUrl ?? BASE_URL;
$accountPath = empty($_SESSION['user_id']) ? 'auth/login.php'
    : (($_SESSION['role'] ?? '') === 'admin' ? 'admin/index.php' : 'account/profile.php');
?>

<div class="announcement-bar">
    Free shipping on orders over $100
</div>

<header class="site-header">
    <div class="container header-content">

        <form action="<?= $baseUrl ?>/shop/search.php"
              method="GET" class="search-form">

            <input type="search"
                   name="q"
                   placeholder="Search for items..."
                   aria-label="Search products">

            <button type="submit">Search</button>
        </form>

        <a href="<?= $baseUrl ?>/index.php" class="brand-logo">
            OUTFIQUE
            <span>FASHION · STYLE · YOU</span>
        </a>

        <div class="header-actions">
            <a href="<?= escape(url($accountPath)) ?>">
                Account
            </a>

            <a href="<?= $baseUrl ?>/cart/">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true" style="vertical-align:middle">
                    <path d="M5 7h14l2 14H3L5 7Z M8 9V6a4 4 0 0 1 8 0v3"/>
                </svg>
                Bag (<?= array_sum($_SESSION['bag'] ?? $_SESSION['cart'] ?? []) ?>)
            </a>
        </div>

    </div>
</header>

<nav class="main-navbar" aria-label="Main navigation">
    <a href="<?= $baseUrl ?>/index.php">Home</a>
    <a href="<?= $baseUrl ?>/shop/category.php?category=men">Men</a>
    <a href="<?= $baseUrl ?>/shop/category.php?category=women">Women</a>
    <a href="<?= $baseUrl ?>/shop/category.php?category=kids">Kids</a>
    <a href="<?= $baseUrl ?>/shop/category.php?category=accessories">Accessories</a>
    <a href="<?= $baseUrl ?>/shop/best-sellers.php">Best Sellers</a>
    <a href="<?= $baseUrl ?>/shop/offers.php">Offers</a>
</nav>
