# Member 3 integration report

Card checkout is based on GitHub main at `34edd0d` on 2026-12-31. See the [shared installation guide](../../database/INSTALL.md). The comparison uses the independent demo as a reference and the shared schema as the installation target.

## Schema comparison

All shared order references use INT UNSIGNED primary keys. The demo had six foreign keys, all in the three order tables. The team adds address ownership and six catalog relationships. IDs below refer to the referenced table's id.

| Table | Demo | Team schema and effect |
| --- | --- | --- |
| users | role VARCHAR(30), password_hash VARCHAR(255), email VARCHAR(150) | role ENUM(customer,admin), password VARCHAR(255), unique email, first_name and last_name VARCHAR(50), phone VARCHAR(25), status ENUM(active,blocked), created and updated timestamps. Shared Accounts verifies credentials and session expiry. Orders verifies the active role for each protected operation. |
| login_attempts | Absent | BIGINT UNSIGNED ID, email, IP and attempted_at with indexes for throttling. Required by shared login. |
| addresses | user_id, full_name VARCHAR(150), phone VARCHAR(30), city VARCHAR(100), shipping_address TEXT | user_id references users. recipient_name VARCHAR(100), phone VARCHAR(25), city unchanged. Combine street(200), building(100), postal_code(20), country(80) and additional_info(255) into the delivery snapshot. is_default and generated default_marker enforce one default per user. created_at timestamp. |
| categories | Absent | Optional parent_id references categories. name(100), unique slug(150), description TEXT and is_active. Both category and parent must be active. |
| products | name(255), price DECIMAL(10,2), active | category_id references categories. name(150), unique slug(191), description TEXT, base_price and nullable sale_price DECIMAL(10,2), is_active, is_featured and creation/update DATETIME. Sale takes precedence. Checks constrain prices to zero or higher and sale to base or lower. |
| product_images | product_id, path(512) | product_id references products. image_path(255), alt_text(150), is_primary, sort_order INT UNSIGNED. Orders follows storefront primary image then ID. |
| sizes and colors | name(50) | Unique names, sizes reduced to 30, colors remain 50. Both gain is_active. Sizes gain unsigned sort_order and colors require hex_code CHAR(7). |
| product_variants | product_id, size_id, color_id, stock INT UNSIGNED | Each ID references products, sizes or colors respectively. Unique combination and unique sku(80), stock_quantity INT UNSIGNED default 0, is_active and updated_at DATETIME. Checkout locks rows and decrements stock. Cancellation restores it once. |
| coupons | code(40), active, nullable expiration, usage_limit, used_count, min_subtotal, kind, amount | code VARCHAR(50) UNIQUE, is_active BOOLEAN, required starts_at and expires_at DATETIME, nullable max_uses INT UNSIGNED, minimum_order and discount_value DECIMAL(10,2), discount_type ENUM(fixed,percentage). Lock the coupon during checkout and count linked orders. Cancellations retain usage. |
| orders | Customer, coupon, checkout key, currency, delivery snapshot, amounts, COD payment, status and timestamps | The payment_method enum adds card alongside cash_on_delivery. user_id references users and nullable coupon_id references coupons. No live address dependency. Unique checkout key and amount checks retained. |
| order_items | Variant and order IDs, product, image, size, color, quantity, unit price and subtotal | Same columns and types. order_id references orders and variant_id references product_variants. One line per variant per order. Keep referenced variants when retiring inventory. |
| order_status_history | Order, old and new status, actor and timestamp | Same columns and types. order_id references orders and changed_by references users. |
| Shopping cart | Session | No SQL table required. Orders synchronizes bag for Catalog and cart for Accounts. Sign-in retains products while rotating identity and clearing coupon and delivery state. |

## Repeat the isolated workflow suite

Run `php tests/orders/run.php` from the checkout root with a configured local MySQL database and permission to create a separate database and trigger. Each run creates and retains a new outfique_orders_test_ database. The CLI suite creates the database itself, strips USE directives and imports the official table definitions, then exercises controlled test rows and all four official seed scripts. No replacement table definitions are used.

## Verification on WampServer

- A separate clean installation with only the official SQL and seeds matched the local installation across 13 tables, 109 columns, 38 indexes, 13 foreign keys and 5 check constraints. The original 322152e base lacked a coupon schema. The subsequent 56b6aa7 team definition superseded the provisional local table. An isolated rehearsal and approved in-place migration preserved the linked order and the single redemption.
- The original 56 automated checks passed, including date windows, caps, minimum order, usage, role and ownership enforcement, CSRF, inactive variants and attributes, shipping boundary, saved addresses, forced rollback, duplicate checkout, cancellation, stock restoration, delivery, tracking, order search and seven shared layouts.
- WAMP verification covered registration, guest bag retention on sign-in, coupon checkout, administrator confirmation and customer access to order history. After migration the spent coupon was rejected and a fresh coupon applied successfully. The final browser run reused the confirmed order.
- Headless Edge exercised cart, checkout, success, customer list and details, admin list and details through localhost at 320, 768 and 1280 pixels. All 21 checks passed with local styles, scripts and the seeded product image. External font requests were blocked during browser automation. No concurrent last-unit stress test was performed.
- PHP syntax passed on 120 tracked PHP files. Intelephense 1.18.5 returned zero diagnostics on 26 Member 3 PHP files.
- Customers can cancel their own pending orders. Delivery settles cash on delivery. The storefront filters disabled sizes and colors. The cart also checks parent category and product visibility.

## Simulated card checkout

Use the card buttons on checkout for sample data. Check that changing to cash clears and hides all card inputs, invalid fields block submission, and Test decline leaves stock and the bag intact. The browser fields have no submission names. Inspect only the request field names and verify that payment and an opaque simulation token are the only payment fields for card checkout. Avoid capturing card values in logs or screenshots.

The suite passed 83 checks including 27 for payment behavior. It covers invalid, stale, cross-user and reused tokens, both successful test brands, displayed payment labels and status transitions. The token authorizes a sandbox scenario only. A browser user can select either success or failure. No real funds are collected or refunded. Cancellation keeps the original paid simulation status and restores stock. Cash on Delivery remains the default.

## Remaining team dependencies

- Inventory and product variant administration return HTTP 500 because both pages call allVariants() and app/modules/administration/models/VariantModel.php is empty. The POST handler at public/actions/administration/variants.php is also empty.
- The dashboard Orders link works. Dashboard counts, recent orders and sales reports remain placeholders. The coupon management model, actions and admin pages are empty. Use an authorized local database owner for development coupons.
- Review, wishlist and contact schemas are empty. Customer administration, reviews, wishlist, about, contact and new arrivals have empty public entry points. Ten official products lack image rows.
