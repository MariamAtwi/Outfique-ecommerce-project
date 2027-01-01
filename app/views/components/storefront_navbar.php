
<?php

require_once __DIR__ . '/../../modules/accounts/models/WishlistModel.php';

$baseUrl = $baseUrl ?? BASE_URL;

$accountPath = empty($_SESSION['user_id'])
    ? 'auth/login.php'
    : (($_SESSION['role'] ?? '') === 'admin'
        ? 'admin/index.php'
        : 'account/profile.php');

$currentUser = currentUser();

$isCustomer = $currentUser !== null
    && ($currentUser['role'] ?? '') !== 'admin';

$wishlistCount = $isCustomer
    ? wishlistCount((int) $currentUser['id'])
    : 0;

$wishlistPath = $isCustomer
    ? 'account/wishlist.php'
    : 'auth/login.php';

?>

<div class="announcement-bar">
    Free shipping on orders over $100
</div>

<header class="site-header">

    <div class="container header-content">

        <form action="<?= $baseUrl ?>/shop/search.php"
              method="GET"
              class="search-form">

            <input type="search"
                   name="q"
                   placeholder="Search for items..."
                   aria-label="Search products">

            <button type="submit">Search</button>

        </form>

        <a href="<?= $baseUrl ?>/index.php"
           class="brand-logo">

            OUTFIQUE

            <span>FASHION · STYLE · YOU</span>

        </a>

        <div class="header-actions">

            <!-- My Account -->

            <a href="<?= escape(url($accountPath)) ?>">

                <svg width="18"
                     height="18"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.6"
                     aria-hidden="true">

                    <circle cx="12" cy="8" r="4"/>

                    <path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>

                </svg>

                <?= $isCustomer ? 'My account' :
                    (empty($_SESSION['user_id']) ? 'Sign in' : 'My account') ?>

            </a>

            <!-- Wishlist -->

            <a href="<?= escape(url($wishlistPath)) ?>"
               class="header-wishlist"
               aria-label="My Wishlist">

                <svg width="25"
                     height="25"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.6"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>

                </svg>

                <?php if ($wishlistCount > 0): ?>

                    <span class="wishlist-count">
                        <?= $wishlistCount ?>
                    </span>

                <?php endif; ?>

            </a>

            <!-- Shopping Bag -->

            <a href="<?= $baseUrl ?>/cart/">

                <svg width="18"
                     height="18"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.6"
                     aria-hidden="true">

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
