
<?php

require_once __DIR__ . '/../app/core/bootstrap.php';

$pageTitle = 'Contact Us | OUTFIQUE';
$baseUrl = BASE_URL;

$pageStylesheet = $baseUrl . '/assets/css/contact.css';

require_once __DIR__ . '/../app/views/components/storefront_header.php';
require_once __DIR__ . '/../app/views/components/storefront_navbar.php';

?>

<!-- CONTACT HERO -->

<section class="contact-hero">

    <div class="contact-hero-content">

        <div class="contact-eyebrow">
            <span></span>
            GET IN TOUCH
            <span></span>
        </div>

        <h1>
            Contact <span>Us</span>
        </h1>

        <p>We’d love to hear from you</p>

    </div>

</section>


<main class="contact-page container">

    <!-- SUCCESS / ERROR NOTIFICATION -->

    <?php if (isset($_SESSION['flash'])): ?>

        <div class="contact-feedback"
             id="contact-feedback"
             role="status"
             aria-live="polite">

            <div class="contact-feedback-icon">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M20 6 9 17l-5-5"/>

                </svg>

            </div>

            <div class="contact-feedback-content">

                <strong>Thank you!</strong>

                <p><?= escape($_SESSION['flash']) ?></p>

            </div>

            <button type="button"
                    class="contact-feedback-close"
                    aria-label="Dismiss notification">

                &times;

            </button>

        </div>

        <?php unset($_SESSION['flash']); ?>

    <?php endif; ?>


    <!-- CONTACT CONTENT -->

    <section class="contact-main">

        <!-- LEFT SIDE -->

        <div class="contact-left">

            <div class="contact-image">

                <img
                    src="<?= $baseUrl ?>/assets/images/contact-store.jpg"
                    alt="OUTFIQUE boutique clothing collection and shopping bag">

            </div>

            <div class="contact-details">

                <div class="contact-section-label">
                    <span></span>
                    OUR DETAILS
                    <span></span>
                </div>

                <h2>Let’s Connect</h2>

                <p class="contact-intro">
                    Our team is here to help! Reach out to us
                    for any questions, suggestions, or support.
                </p>

                <!-- PHONE -->

                <div class="contact-item">

                    <div class="contact-icon">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2
                            19.79 19.79 0 0 1-8.63-3.07
                            19.5 19.5 0 0 1-6-6
                            19.79 19.79 0 0 1-3.07-8.67
                            A2 2 0 0 1 4.11 2h3
                            a2 2 0 0 1 2 1.72
                            c.12.96.36 1.9.7 2.79
                            a2 2 0 0 1-.45 2.11L8.09 9.91
                            a16 16 0 0 0 6 6l1.27-1.27
                            a2 2 0 0 1 2.11-.45
                            c.89.34 1.83.58 2.79.7
                            A2 2 0 0 1 22 16.92Z"/>

                        </svg>

                    </div>

                    <div>
                        <h3>Phone</h3>

                        <a href="tel:+9611555014">
                            +961 1 555 014
                        </a>
                    </div>

                </div>


                <!-- EMAIL -->

                <div class="contact-item">

                    <div class="contact-icon">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <rect x="3" y="5" width="18" height="14" rx="2"/>

                            <path d="m3 7 9 6 9-6"/>

                        </svg>

                    </div>

                    <div>
                        <h3>Email</h3>

                        <a href="mailto:hello@outfique.com">
                            hello@outfique.com
                        </a>
                    </div>

                </div>


                <!-- STORE -->

                <div class="contact-item">

                    <div class="contact-icon">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>

                            <circle cx="12" cy="10" r="2.5"/>

                        </svg>

                    </div>

                    <div>
                        <h3>Our Store</h3>

                        <p>Hamra, Beirut, Lebanon</p>
                    </div>

                </div>

            </div>

        </div>


        <!-- RIGHT SIDE - CONTACT FORM -->

        <div class="contact-form-card">

            <div class="contact-section-label">
                <span></span>
                SEND US A MESSAGE
                <span></span>
            </div>

            <h2>How can we help?</h2>

            <form action="<?= escape(url('actions/catalog/contact.php')) ?>"
                  method="POST"
                  class="contact-form">

                <?= csrfField() ?>

                <div class="contact-form-row">

                    <input
                        type="text"
                        name="full_name"
                        placeholder="Full Name *"
                        maxlength="120"
                        autocomplete="name"
                        required>

                    <input
                        type="email"
                        name="email"
                        placeholder="Email Address *"
                        maxlength="150"
                        autocomplete="email"
                        required>

                </div>

                <select name="subject" required>

                    <option value="" disabled selected>
                        Subject *
                    </option>

                    <option value="Order Inquiry">
                        Order Inquiry
                    </option>

                    <option value="Product Information">
                        Product Information
                    </option>

                    <option value="Shipping and Delivery">
                        Shipping and Delivery
                    </option>

                    <option value="Returns and Exchanges">
                        Returns and Exchanges
                    </option>

                    <option value="Other">
                        Other
                    </option>

                </select>

                <textarea
                    name="message"
                    placeholder="Your Message *"
                    rows="5"
                    maxlength="3000"
                    required></textarea>

                <button type="submit"
                        class="contact-submit-button">

                    Send Message

                    <span>→</span>

                </button>

            </form>

        </div>

    </section>


    <!-- BOTTOM CTA -->

    <section class="contact-bottom">

        <div class="contact-bottom-icon">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5">

                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>

            </svg>

        </div>

        <div class="contact-bottom-divider"></div>

        <div class="contact-bottom-text">

            <h3>We’re here for you</h3>

            <p>Your satisfaction is our priority.</p>

        </div>

        <a href="<?= $baseUrl ?>/shop/index.php"
           class="contact-browse-button">

            Browse Collection

            <span>→</span>

        </a>

    </section>

</main>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const notification = document.getElementById('contact-feedback');

    if (!notification) {
        return;
    }

    function dismissNotification() {

        if (!notification.isConnected) {
            return;
        }

        notification.classList.add('contact-feedback-hide');

        setTimeout(function () {
            notification.remove();
        }, 350);

    }

    const closeButton = notification.querySelector(
        '.contact-feedback-close'
    );

    if (closeButton) {
        closeButton.addEventListener('click', dismissNotification);
    }

    setTimeout(dismissNotification, 4000);

});
</script>


<?php
require_once __DIR__ . '/../app/views/components/storefront_footer.php';
?>
