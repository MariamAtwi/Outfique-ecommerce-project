<?php
$pageTitle = 'OUTFIQUE | Fashion • Style • You';

require_once __DIR__ . '/../app/views/components/storefront_header.php';
require_once __DIR__ . '/../app/views/components/storefront_navbar.php';
?>

<main>

    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-content">
            <p>THE OUTFIQUE COLLECTION</p>

            <h1>Dress Beyond <em>Ordinary.</em></h1>

            <p>
                A study in quiet confidence.
                Discover modern fashion and timeless pieces.
            </p>

            <a href="<?= $baseUrl ?>/shop/index.php"
               class="btn btn-primary">
                Explore the Collection &rarr;
            </a>
        </div>

        <img class="hero-image"
             src="<?= $baseUrl ?>/assets/images/hero.PNG"
             alt="OUTFIQUE fashion collection">

    </section>

    <!-- Categories Section -->
    <section class="home-section container">

    <div class="section-heading">
        <div>
            <p class="section-label">01 / THE NEW SEASON</p>
            <h2>The New Edit</h2>
        </div>

        <a href="<?= $baseUrl ?>/shop/new-arrivals.php">
            VIEW ALL NEW IN &nearr;
        </a>
    </div>

    <div class="product-grid">

       

    <?php
    $products = [
        [
            'name' => 'The Sculpted Blazer',
            'category' => '01 / TAILORING',
            'price' => 168,
            'color' => 'Burgundy',
            'image' => $baseUrl . '/assets/images/blazer.PNG'
        ],
        [
            'name' => 'The Column Trouser',
            'category' => '02 / TAILORING',
            'price' => 128,
            'color' => 'Espresso',
            'image' => $baseUrl . '/assets/images/trousers.PNG'
        ],
        [
            'name' => 'The Soft Drape Knit',
            'category' => '03 / KNITWEAR',
            'price' => 98,
            'color' => 'Oat',
            'image' => $baseUrl . '/assets/images/knit.PNG'
        ],
        [
            'name' => 'The Fold Shoulder Bag',
            'category' => '04 / ACCESSORIES',
            'price' => 148,
            'color' => 'Oxblood',
            'image' => $baseUrl . '/assets/images/bag.PNG'
        ]
    ];

    foreach ($products as $product) {
        include __DIR__ . '/../app/views/components/product_card.php';
    }
    ?>

</div>
</section>
</main>

<?php
require_once __DIR__ . '/../app/views/components/storefront_footer.php';
?>
