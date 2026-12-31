<?php
$baseUrl = $baseUrl ?? BASE_URL;
$accountPath = empty($_SESSION['user_id']) ? 'auth/login.php'
    : (($_SESSION['role'] ?? '') === 'admin' ? 'admin/index.php' : 'account/profile.php');
?>
<footer class="site-footer">
    <div class="container footer-grid">

        <div class="footer-brand">
            <h2>OUTFIQUE</h2>
            <p>Fashion · Style · You</p>
            <p>Discover modern fashion and timeless pieces.</p>
        </div>

        <div class="footer-links">
            <h4>Shop</h4>
            <a href="<?= $baseUrl ?>/shop/category.php?category=men">Men</a>
            <a href="<?= $baseUrl ?>/shop/category.php?category=women">Women</a>
            <a href="<?= $baseUrl ?>/shop/category.php?category=kids">Kids</a>
            <a href="<?= $baseUrl ?>/shop/category.php?category=accessories">Accessories</a>
            <a href="<?= $baseUrl ?>/shop/offers.php">Offers</a>
        </div>

        <div class="footer-links">
            <h4>Customer Care</h4>
            <a href="<?= escape(url($accountPath)) ?>">My Account</a>
            <a href="<?= $baseUrl ?>/about.php">About Us</a>
            <a href="<?= $baseUrl ?>/contact.php">Contact Us</a>
        </div>

    </div>

    <div class="footer-bottom">
        &copy; <?= date('Y') ?> OUTFIQUE.
        All rights reserved.
    </div>
</footer>

</body>
</html>