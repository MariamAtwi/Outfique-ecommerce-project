# Outfique

For a fresh installation or an existing catalog, follow [the database installation guide](database/INSTALL.md). It covers accounts, catalog, coupons, orders, all 55 sample products and their photos. Back up the selected database first. Schema scripts 01 and 03 and seeds 01–04 explicitly target `clothing_store_db`. Use one consistent target throughout.

## Accounts on WampServer

1. Start Apache and MySQL. Use PHP 8.2+ with pdo_mysql and mbstring.
2. In phpMyAdmin import database/schema/01_create_database.sql. Select clothing_store_db, then import database/schema/02_create_users.sql. These scripts create missing tables only. Compare any existing tables before import.
3. Copy app/config/local.example.php to app/config/local.php and set the local credentials. The example defaults to Wamp's local root account without a password. Keep local.php untracked. Use a dedicated database user outside local development.
4. Open http://localhost/Outfique-ecommerce-project/public/auth/register.php and register. For a local administrator, change the role of a trusted test account to admin in phpMyAdmin and sign in again.

Keep app and database inaccessible over HTTP. Use public as the web root for deployment. Never expose the local setup to the internet.

## Storefront setup and verification

After completing all six seeds in the [installation guide](database/INSTALL.md), run `php tests/catalog/catalog_smoke.php` from the project root using the configured development database. Run this read-only fixture check before placing orders or editing stock. Expect 55 products, 496 variants, 6,442 units, 12 offers, 12 featured products and 55 linked photographs.

Open `/Outfique-ecommerce-project/public/index.php` under the default project path, or `/index.php` when serving `public/` directly. Check Shop All, Accessories, Offers, Best Sellers and the shopping bag.

The [image manifest](docs/catalog-image-manifest.csv) records the primary catalog color and the photographed color separately. A photographed color does not create a purchasable variant. The Women category uses `public/assets/images/category-women.jpg` separately. The Column Trouser retains the case-sensitive `trousers.PNG` path. Refresh cached assets if a previous photograph appears.

## Shared PHP interface

Require app/core/bootstrap.php before output. Use db() for PDO or queryDb($sql, $parameters) for prepared statements. Use url() with a path relative to public. Use escape() for HTML text. Check requireCustomer() or requireAdmin() on every protected route, including actions. Use currentUser() for active identity and role. Use csrfField() and verifyCsrfToken() for account forms. Orders forms use the orders bootstrap, Orders\postFields() and the orders token.

Session user_id references users.id (INT UNSIGNED). Guest cart data in the cart key survives sign-in. Logout and 30 minutes of inactivity clear the session. Persist customer carts separately if needed. Checkout must filter addresses by authenticated user_id and copy delivery details into the order.

The CLI smoke test in tests/accounts requires an isolated fresh outfique_test database, a matching local.php, and a loopback PHP server on port 38519 rooted at a disposable project copy. Set OUTFIQUE_TEST=isolated only in that environment. It writes fixture users, addresses and roles.
