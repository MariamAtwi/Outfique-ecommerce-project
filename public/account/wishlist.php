
<?php

require_once __DIR__ . '/../../app/core/bootstrap.php';

requireCustomer();

require_once __DIR__ . '/../../app/modules/accounts/models/WishlistModel.php';

$pageTitle = 'My Wishlist | OUTFIQUE';

$baseUrl = BASE_URL;

$userId = (int) currentUser()['id'];

$products = wishlistGetProducts($userId);

require_once __DIR__ . '/../../app/views/components/storefront_header.php';
require_once __DIR__ . '/../../app/views/components/storefront_navbar.php';

?>

<main class="wishlist-page container">

    <!-- Page Heading -->

    <section class="wishlist-heading">

        <p class="wishlist-eyebrow">
            YOUR PERSONAL COLLECTION
        </p>

        <h1>
            My <span>Wishlist</span>
        </h1>

        <p class="wishlist-subtitle">
            Your favourite pieces, all in one place.
        </p>

    </section>

    <!-- Saved Products -->

    <?php if (!empty($products)): ?>

        <div class="wishlist-products">

            <?php foreach ($products as $product): ?>

                <article class="wishlist-card">

                    <!-- Product Image -->

                    <a href="<?= $baseUrl ?>/shop/product.php?id=<?= (int) $product['id'] ?>"
                       class="wishlist-product-image">

                        <?php

                        $imageExists = !empty($product['image'])
                            && is_file(
                                dirname(__DIR__) . '/' .
                                ltrim($product['image'], '/')
                            );

                        ?>

                        <?php if ($imageExists): ?>

                            <img
                                src="<?= escape($baseUrl . '/' . ltrim($product['image'], '/')) ?>"
                                alt="<?= escape($product['name']) ?>">

                        <?php else: ?>

                            <span class="catalog-placeholder">
                                O
                            </span>

                        <?php endif; ?>

                    </a>

                    <!-- Product Information -->

                    <div class="wishlist-product-info">

                        <p class="wishlist-category">
                            <?= escape($product['category']) ?>
                        </p>

                        <h2>
                            <a href="<?= $baseUrl ?>/shop/product.php?id=<?= (int) $product['id'] ?>">
                                <?= escape($product['name']) ?>
                            </a>
                        </h2>

                        <div class="wishlist-price">

                            <?php if (
                                $product['sale_price'] !== null
                                && $product['sale_price'] < $product['price']
                            ): ?>

                                <del>
                                    $<?= number_format($product['price'], 2) ?>
                                </del>

                                <span>
                                    $<?= number_format($product['sale_price'], 2) ?>
                                </span>

                            <?php else: ?>

                                <span>
                                    $<?= number_format($product['price'], 2) ?>
                                </span>

                            <?php endif; ?>

                        </div>

                        <!-- View Details -->

                        <a href="<?= $baseUrl ?>/shop/product.php?id=<?= (int) $product['id'] ?>"
                           class="wishlist-view-button">

                            View Details

                        </a>

                        <!-- Remove from Wishlist -->

                        <form method="POST"
                              action="<?= escape(url('actions/accounts/index.php')) ?>">

                            <?= csrfField() ?>

                            <input type="hidden"
                                   name="action"
                                   value="wishlist_remove">

                            <input type="hidden"
                                   name="product_id"
                                   value="<?= (int) $product['id'] ?>">

                            <input type="hidden"
                                   name="return_to"
                                   value="account/wishlist.php">

                            <button type="submit"
                                    class="wishlist-remove-button">

                                <svg width="21"
                                     height="21"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.6"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">

                                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>

                                </svg>

                                Remove from Wishlist

                            </button>

                        </form>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <!-- Empty Wishlist -->

        <section class="wishlist-empty">

            <svg width="55"
                 height="55"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.4"
                 aria-hidden="true">

                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>

            </svg>

            <h2>Your wishlist is empty</h2>

            <p>
                Start discovering your favourite styles and save them here.
            </p>

            <a href="<?= $baseUrl ?>/shop/index.php"
               class="wishlist-explore-button">

                Explore Collection →

            </a>

        </section>

    <?php endif; ?>

    <!-- Bottom Collection Section -->

    <section class="wishlist-discover">

        <div class="wishlist-divider">

            <span></span>

            <svg width="55"
                 height="55"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.3"
                 aria-hidden="true">

                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>

            </svg>

            <span></span>

        </div>

        <h2>Love something else?</h2>

        <p>
            Discover more styles and add them to your wishlist.
        </p>

        <a href="<?= $baseUrl ?>/shop/index.php"
           class="wishlist-explore-button">

            Explore Collection

            <span>→</span>

        </a>

    </section>

</main>

<?php
require_once __DIR__ . '/../../app/views/components/storefront_footer.php';
?>
