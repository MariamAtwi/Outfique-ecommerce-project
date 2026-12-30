<?php
/** @var array $product */
?>
<article class="product-card">

    <img src="<?= htmlspecialchars($product['image']) ?>"
         alt="<?= htmlspecialchars($product['name']) ?>">

    <div class="product-info">

        <p><?= htmlspecialchars($product['category']) ?></p>

        <h4><?= htmlspecialchars($product['name']) ?></h4>

        <span class="product-price">
            $<?= number_format($product['price'], 2) ?>
        </span>

        <p><?= htmlspecialchars($product['color']) ?></p>

    </div>

</article>