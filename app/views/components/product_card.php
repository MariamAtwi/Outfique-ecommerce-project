<?php
/** @var array $product */
?>

<article class="product-card">

    <a href="<?= $baseUrl ?>/shop/product.php?id=<?= (int)($product['id'] ?? 0) ?>"
       style="text-decoration: none; color: inherit;">

        <?php if (!empty($product['image'])): ?>
            <img src="<?= htmlspecialchars($product['image']) ?>"
                 alt="<?= htmlspecialchars($product['name']) ?>">
        <?php else: ?>
            <span class="catalog-placeholder" aria-label="Photo coming soon" role="img">O</span>
        <?php endif; ?>

        <div class="product-info">

            <p><?= htmlspecialchars($product['category']) ?></p>

            <h4><?= htmlspecialchars($product['name']) ?></h4>

           <span class="product-price">

    <?php if (isset($product['sale_price']) &&
              $product['sale_price'] < $product['price']): ?>

        <del class="original-price">
            $<?= number_format($product['price'], 2) ?>
        </del>

        <span class="sale-price">
            $<?= number_format($product['sale_price'], 2) ?>
        </span>

    <?php else: ?>

        $<?= number_format($product['price'], 2) ?>

    <?php endif; ?>

</span>

            <p><?= htmlspecialchars($product['color'] ?? '') ?></p>

        </div>

    </a>

</article>