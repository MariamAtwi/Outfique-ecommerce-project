
<?php
require_once __DIR__ . '/../app/core/bootstrap.php';

$pageTitle = 'About Us | OUTFIQUE';
$pageStylesheet = BASE_URL . '/assets/css/about.css';

require_once __DIR__ . '/../app/views/components/storefront_header.php';
require_once __DIR__ . '/../app/views/components/storefront_navbar.php';
?>

<main class="about-page">

    <!-- HERO -->
    <section class="about-hero">
        <div class="about-hero-copy">
            <p class="about-eyebrow">THE STORY BEHIND OUTFIQUE</p>

            <h1>
                Style is personal.<br>
                <em>Make it yours.</em>
            </h1>

            <p class="about-lead">
                We believe getting dressed should feel effortless,
                expressive, and entirely your own. OUTFIQUE brings
                together timeless style and modern essentials for every day.
            </p>

            <a class="about-button" href="<?= BASE_URL ?>/shop/index.php">
                Discover the collection →
            </a>
        </div>

        <div class="about-hero-visual">
            <img
                src="<?= BASE_URL ?>/assets/images/about-hero.png"
                alt="Woman wearing an elegant burgundy blazer"
            >
            <span class="about-image-note">FASHION · STYLE · YOU</span>
        </div>
    </section>


    <!-- WHO WE ARE -->
    <section class="about-intro about-container">

        <div class="about-section-kicker">
            01 / WHO WE ARE
        </div>

        <div class="about-intro-content">

            <h2>
                More than what you wear.<br>
                <em>It's how you feel.</em>
            </h2>

            <div>
                <p>
                    OUTFIQUE is a fashion destination built around
                    confidence, individuality, and the beauty of
                    everyday dressing.
                </p>

                <p>
                    From considered wardrobe staples to statement
                    pieces, our collections are selected to help
                    you find a look that feels unmistakably you.
                </p>

                <p>
                    We bring men's and women's styles together
                    in one place, making it easier to explore,
                    mix, and create outfits for every moment.
                </p>
            </div>

        </div>
    </section>


    <!-- BRAND STORY -->
    <section class="about-story">

        <div class="about-story-image">
            <img
                src="<?= BASE_URL ?>/assets/images/about-story.png"
                alt="OUTFIQUE shopping bag and curated fashion collection"
            >
        </div>

        <div class="about-story-copy">

            <p class="about-eyebrow">OUR APPROACH</p>

            <h2>
                Timeless pieces.<br>
                <em>Modern perspective.</em>
            </h2>

            <p>
                We're drawn to clean lines, thoughtful details,
                and versatile pieces that work beyond a single
                season.
            </p>

            <p>
                Our approach is simple: make style feel
                considered, accessible, and easy to make your own.
            </p>

            <a class="about-text-link"
               href="<?= BASE_URL ?>/shop/index.php">
                Explore what inspires you ↗
            </a>

        </div>
    </section>


    <!-- LIFESTYLE -->
    <section class="about-lifestyle">

        <div class="about-lifestyle-image">
            <img
                src="<?= BASE_URL ?>/assets/images/about-lifestyle.png"
                alt="Woman wearing an elegant cream outfit"
            >
        </div>

        <div class="about-lifestyle-copy">

            <p class="about-eyebrow">WHY CHOOSE OUTFIQUE?</p>

            <h2>
                Your style,<br>
                <em>our priority.</em>
            </h2>

            <p>
                We're committed to making fashion feel personal,
                from thoughtfully selected styles to a smooth
                and welcoming shopping experience.
            </p>

            <a class="about-button"
               href="<?= BASE_URL ?>/shop/index.php">
                Shop now →
            </a>

        </div>

        <div class="about-lifestyle-stats">
            <div>
                <strong>100%</strong>
                <span>Style focused</span>
            </div>

            <div>
                <strong>Fast</strong>
                <span>Shipping</span>
            </div>

            <div>
                <strong>Dedicated</strong>
                <span>Support</span>
            </div>

            <div>
                <strong>Happy</strong>
                <span>Customers</span>
            </div>
        </div>

    </section>


    <!-- OUR VALUES -->
    <section class="about-values about-container">

        <div class="about-values-heading">
            <p class="about-eyebrow">THE OUTFIQUE POINT OF VIEW</p>
            <h2>What matters to us</h2>
        </div>

        <div class="about-value-grid">

            <article class="about-value">
                <span>01</span>
                <h3>Personal style</h3>
                <p>
                    Wear what feels like you. Your style should
                    reflect your personality.
                </p>
            </article>

            <article class="about-value">
                <span>02</span>
                <h3>Everyday confidence</h3>
                <p>
                    Pieces that help you feel comfortable,
                    put-together, and ready for the day.
                </p>
            </article>

            <article class="about-value">
                <span>03</span>
                <h3>Timeless design</h3>
                <p>
                    A thoughtful balance of modern looks and
                    wardrobe essentials.
                </p>
            </article>

        </div>
    </section>


    <!-- FINAL CTA -->
    <section class="about-cta">

        <p class="about-eyebrow">YOUR STYLE STARTS HERE</p>

        <h2>
            Dress beyond <em>ordinary.</em>
        </h2>

        <p>
            Find the pieces that make every outfit feel like your own.
        </p>

        <a class="about-button about-button-light"
           href="<?= BASE_URL ?>/shop/index.php">
            Shop the collection →
        </a>

    </section>

</main>

<?php
require_once __DIR__ . '/../app/views/components/storefront_footer.php';
?>
