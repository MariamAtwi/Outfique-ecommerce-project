# Member 3 integration

The shared PHP, schema, seed and documentation placeholders were empty during implementation. These are proposed contracts for team review. The store needs the dependencies below before authenticated use.

## Setup

1. Configure the ignored app/config/local.php from the existing example. Use 64-bit PHP 8.2+, PDO MySQL, strict SQL mode and InnoDB. Serve public/ as the document root or under the project directory in WAMP.
2. Compare the shared schemas to the fixture definitions in run.php. Check SHOW CREATE TABLE for users, product_variants and coupons. Each referenced id must be an indexed INT UNSIGNED primary key. Confirm shared tables use InnoDB. Adapt module queries if the team chooses other names.
3. Select clothing_store_db explicitly and import database/schema/05_create_orders.sql only after confirming dependencies. CREATE IF NOT EXISTS cannot upgrade an existing provisional table. Review any differences separately before migration.
4. Connect shared header, footer, flash, navbar and admin sidebar when implemented. The temporary orders layout lives in app/modules/orders/views.php. Google Fonts supplies Inter and Playfair Display with local fallbacks.

## Proposed contracts

- Accounts sets $_SESSION['user_id'] after login, regenerates the session ID and clears private checkout state on logout or account changes. Orders checks users.role directly for admin. No test login exists. Saved addresses use user_id, full_name, phone, city and shipping_address. Orders copy the delivery fields.
- Catalog can link to cart/?product_id=ID or POST action=add, variant_id, quantity and csrf to actions/orders/cart.php under public. Initialize $_SESSION['orders_token'] with bin2hex(random_bytes(32)) if missing and send its escaped value in csrf. Count units with array_sum($_SESSION['bag'] ?? []). Variants uniquely identify product, size and color. Active products supply price. The first product_images.path by id is relative to public under uploads/products/ or assets/images/. No product assets were present.
- Administration owns coupons. The module locks the matching row at checkout and increments used_count. Codes should be unique. Require active, unexpired coupons above or at min_subtotal with remaining global usage. Fixed amounts use currency units. Percent amounts use percentage points rounded half up to cents. Cancellation leaves usage consumed.
- PricingService constants set USD and 500 cents flat delivery. Cart limits each variant to 999 units. Customers may cancel pending orders. Admin may cancel through processing or move forward one step. Delivery records COD as paid. History stores actor IDs and database timestamps.
- The order ID is the displayed number. A unique checkout key prevents replay. Cart edits invalidate the key. All product and shipping values are snapshots except that images refer to files by path.

## Outstanding team integration

The following shared files were placeholders at review time. Confirm these contracts before running against the shared store.

| Area | Required handoff |
| --- | --- |
| Shared bootstrap | Coordinate `app/core/bootstrap.php`, session settings, CSRF helpers, redirects, database access and error handling with `app/modules/orders/bootstrap.php`. Keep the same session across the storefront and account routes. Restrict web access to application files, configuration and backups. |
| Accounts | Implement `public/auth/login.php` and `public/admin/login.php`. Supply `users(id, role)` and `addresses(id, user_id, full_name, phone, city, shipping_address)` in `02_create_users.sql`. Confirm the literal admin role and clear delivery, coupon, checkout and token state on account changes. Checkout queries addresses even when none are saved. |
| Catalog | Implement `public/shop/index.php`, product links and the storefront home link. Supply `products(id, name, price, active)`, `product_images(id, product_id, path)`, `product_variants(id, product_id, size_id, color_id, stock)` and both `sizes` and `colors` with id and name in `03_create_catalog.sql`. Supply product assets and agree on retaining referenced variants and images. |
| Administration | Supply `coupons(id, code, active, expires_at, usage_limit, used_count, min_subtotal, kind, amount)` in `04_create_coupons.sql`. Use unique codes, zero initial usage, nullable expiration and usage limit, and kinds `fixed` or `percent`. Coordinate inventory writes with checkout row locks. |
| Store rules | Confirm currency, flat shipping, two-decimal product prices, coupon rounding and usage on cancellation, quantity limits, status transitions, cancellation eligibility and automatic COD settlement on delivery. Agree on a database time zone for coupon expiry and history. |

Run the shared schemas before the orders schema. Confirm the shared layout and login redirects work under the actual deployment path. The fixture suite supplies its own minimal tables and session values. Production account and catalog integration, concurrent checkout and live browser acceptance remain team verification tasks.

## Verification

Run from the repository root with WAMP PHP and local CREATE DATABASE privileges.

```powershell
C:/wamp64/bin/php/php8.2.36/php.exe tests/orders/run.php
```

Each run creates and retains a new outfique_orders_test_ database with a random suffix. Only fixture data is written there. Open the printed temporary HTML file to measure horizontal overflow in 21 frames. Fixtures use inline CSS without remote fonts or page JavaScript. For live acceptance, test real account sessions, the catalog handoff, saved address selection, concurrent purchases of the last unit and the full admin flow with shared data.
