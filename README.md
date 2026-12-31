# Outfique

**Before importing SQL**, verify the MySQL host and port and back up any existing development database. The database creation script, catalog schema and seeds select `clothing_store_db` even if you selected another database in phpMyAdmin. For a different database name, use a separate development instance or adjust all database creation and selection statements in private copies before importing. Match `db_name` in your local PHP configuration to the target.

## Accounts on WampServer

1. Start Apache and MySQL. Use PHP 8.2+ with pdo_mysql and mbstring.
2. In phpMyAdmin import database/schema/01_create_database.sql. Select clothing_store_db, then import database/schema/02_create_users.sql. These scripts create missing tables only. Compare any existing tables before import.
3. Copy app/config/local.example.php to app/config/local.php and set the local credentials. The example defaults to Wamp's local root account without a password. Keep local.php untracked. Use a dedicated database user outside local development.
4. Open http://localhost/Outfique-ecommerce-project/public/auth/register.php and register. For a local administrator, change the role of a trusted test account to admin in phpMyAdmin and sign in again.

Keep app and database inaccessible over HTTP. Use public as the web root for deployment. Never expose the local setup to the internet.

## Storefront database setup

Use the catalog schema from `main` as the source of truth. For a fresh development instance, complete steps 1–3 above, then import these files in order on the same MySQL instance.

1. `database/schema/03_create_catalog.sql`
2. `database/seeds/01_categories.sql`
3. `database/seeds/02_sizes.sql`
4. `database/seeds/03_colors.sql`
5. `database/seeds/04_sample_products.sql`

For an existing team database, skip schema creation if the shared tables are installed. Load sample data only in a development database where you want the fixtures. Check `SHOW COLUMNS FROM products` and `SHOW COLUMNS FROM product_variants` first. The shared schema uses `base_price`, `is_featured`, product `slug` and variant `sku`. Older storefront databases with `price` and `is_bestseller` need a separate migration or a fresh isolated instance. Running `CREATE TABLE IF NOT EXISTS` will leave existing columns unchanged.

Set `db_host` and `db_port` in untracked `app/config/local.php` to match your server. For MAMP over TCP, use `127.0.0.1` and the MySQL port shown in MAMP (often `8889`). The default port is `3306`.

With the default local project path, open `/Outfique-ecommerce-project/public/index.php` and `/Outfique-ecommerce-project/public/shop/index.php`. A fresh sample import gives four homepage cards with images, 14 Shop All products and 150 variants. Women, Men and Kids each have four products. Accessories has two.

A fresh import shows two offers, The Sculpted Blazer ($168 to $135) and The Column Trouser ($128 to $99). Repeating the seeds skips existing product slugs and preserves their prices, including empty sale prices. It can add missing images and variants. To preview both offers with an older catalog, use a fresh isolated import. Check import warnings and verify the counts above before relying on the result.

## Shared PHP interface

Require app/core/bootstrap.php before output. Use db() for PDO or queryDb($sql, $parameters) for prepared statements. Use url() with a path relative to public. Use escape() for HTML text. Check requireCustomer() or requireAdmin() on every protected route, including actions. Use currentUser() for active identity and role. Include csrfField() in POST forms and call verifyCsrfToken() before changes.

Session user_id references users.id (INT UNSIGNED). Guest cart data in the cart key survives sign-in. Logout and 30 minutes of inactivity clear the session. Persist customer carts separately if needed. Checkout must filter addresses by authenticated user_id and copy delivery details into the order. Add links to orders and wishlist once those routes are implemented.

The CLI smoke test in tests/accounts requires an isolated fresh outfique_test database, a matching local.php, and a loopback PHP server on port 38519 rooted at a disposable project copy. Set OUTFIQUE_TEST=isolated only in that environment. It writes fixture users, addresses and roles.
