# OUTFIQUE shared database installation

Use the schema and application files from the same checkout. This guide covers the team schema at `56b6aa7` plus the Member 3 integration. The paths in the import table are relative to the database directory. Each teammate runs their own local MySQL database. Pulling Git changes does not copy database rows, accounts or local credentials.

## Fresh WampServer setup

1. After the integration is merged, pull main with `git pull --ff-only origin main` from a clean main checkout. Place the project under the WAMP www directory. Start Apache and MySQL. Use PHP 8.2 or newer with PDO MySQL and mbstring, InnoDB and MySQL 8.0.16 or newer with enforced checks. Tested on MySQL 9.7.4.
2. Copy `app/config/local.example.php` to `app/config/local.php` only if the latter is absent. Set db_host, db_name (`clothing_store_db`), db_user and db_pass. Add db_port if MySQL uses a port other than 3306. Keep this file private. Use the same server and port in phpMyAdmin or the MySQL console. Use a database administrator for installation and a restricted application account for normal use.
3. Run the following check. If it returns any entries, follow the existing database section before importing anything.

```sql
SELECT table_name FROM information_schema.tables
WHERE table_schema='clothing_store_db';
```

4. In phpMyAdmin import the following files one at a time in order. Select clothing_store_db after the first import and keep it selected. Some scripts explicitly select that name. Stop if an import reports an error. The SQL files for reviews/wishlist and contact messages are empty at this revision.

| Step | File |
| --- | --- |
| 1 | schema/01_create_database.sql |
| 2 | schema/02_create_users.sql |
| 3 | schema/03_create_catalog.sql |
| 4 | schema/04_create_coupons.sql |
| 5 | schema/05_create_orders.sql |
| 6 | seeds/01_categories.sql |
| 7 | seeds/02_sizes.sql |
| 8 | seeds/03_colors.sql |
| 9 | seeds/04_sample_products.sql |

5. Verify the installation in MySQL.

```sql
USE clothing_store_db;
SHOW TABLES;
SELECT COUNT(*) AS foreign_keys FROM information_schema.referential_constraints
WHERE constraint_schema=DATABASE();
SELECT (SELECT COUNT(*) FROM categories) AS categories,
       (SELECT COUNT(*) FROM sizes) AS sizes,
       (SELECT COUNT(*) FROM colors) AS colors,
       (SELECT COUNT(*) FROM products) AS products,
       (SELECT COUNT(*) FROM product_images) AS images,
       (SELECT COUNT(*) FROM product_variants) AS variants;
```

Expect 13 tables, 13 foreign keys, 4 categories, 7 sizes, 10 colors, 14 products, 4 images and 150 variants on a fresh install. Only four products have official image records. No accounts, orders or coupons are seeded.

## Existing database

Export structure and data before updating. Review SHOW CREATE TABLE for each existing table against schema/02 through 05. CREATE TABLE IF NOT EXISTS skips existing definitions. It cannot rename columns or repair a demo schema. Never import the demo database over a team installation.

- If users and catalog already match and coupons and orders are missing, select clothing_store_db and import 04 then 05. If only one table group is missing, import only the missing compatible group after checking its dependencies.
- If all definitions match, no schema import is needed. Only import missing seed data after reviewing the existing catalog.
- If definitions differ, preserve the original database and test a reviewed migration on a copy. Check unsigned IDs, foreign keys, unique constraints, nullability, indexes and defaults. The current coupons contract requires code, discount_type (fixed or percentage), discount_value, minimum_order, max_uses, starts_at, expires_at and is_active. Usage comes from orders.coupon_id. Reconcile historical counts with linked orders before migrating older counters. Never discard unmatched usage or assume dates for active promotions.
- For a separate trial installation, replace every explicit database name in copies of the SQL files with the trial name. Selecting a different database alone is insufficient.

For a legacy coupon table, map kind to discount_type (percent becomes percentage), amount to discount_value, min_subtotal to minimum_order, usage_limit to max_uses and active to is_active. Preserve IDs and verify every orders.coupon_id still points to its original coupon. Compare used_count with the number of linked orders including cancellations. Resolve any differences and missing validity dates with the promotion owner before applying changes. Compare the migrated copy against a fresh installation, then repeat the verification queries and test checkout on that copy before updating a populated database.

## Local access and verification

Open [OUTFIQUE](http://localhost/Outfique-ecommerce-project/public/). Substitute your checkout folder if renamed. Apache can also serve public as the document root. No preview process is required.

1. Register a customer through auth/register.php. Sign in through auth/login.php. Pick a product such as The Column Trouser, choose size and color and add it to the bag.
2. To test administration, use a separate dedicated local account. Register it normally, have the authorized local database owner verify the account and assign it the admin role in users, then sign out and sign in again. Never share passwords, hardcode an admin session or promote an unverified account.
3. For an optional local coupon test, a database owner can run the following once on a development database. It adds a new single-use code. It is separate from the official seeds.

```sql
INSERT INTO coupons (code,discount_type,discount_value,minimum_order,max_uses,starts_at,expires_at,is_active)
VALUES ('LOCAL10','percentage',10.00,0.00,1,NOW(),NOW()+INTERVAL 1 DAY,1);
```

4. Use Bag, apply the code, proceed to checkout, enter the delivery details and submit once. Shipping is USD 5 through a discounted subtotal of USD 100 and free above it. Checkout writes a real order and reduces stock.
5. Use View Order or Account > Orders > View Details. In another browser profile sign in as admin and use Dashboard > Orders > View Details. Use the order ID created on your own machine. A customer may only see their own orders.
6. See [the verification report](../tests/orders/README.md) for the repeatable isolated CLI suite, known gaps and workflow rules.
