# OUTFIQUE development database

Use the schema and application files from the same checkout. This checkout includes the Member 3 card simulation migration. The paths in the import table are relative to the database directory. Each teammate runs their own local MySQL database. Pulling Git changes does not copy database rows, accounts or local credentials.

## Choose the target first

Copy `app/config/local.example.php` to `app/config/local.php` only if absent. Set the local host, port, database and login. For MAMP use 127.0.0.1 and the configured TCP port (often 8889). Keep credentials out of Git. Confirm your connection in phpMyAdmin or the MySQL client.

```sql
SELECT DATABASE(), @@hostname, @@port;
SHOW TABLES;
```

**Schema files 01 and 03 and seeds 01–04 explicitly select clothing_store_db.** Selecting a different database in the UI alone is insufficient. For a fresh custom name, replace that name consistently in private copies of those scripts or use a separate test instance. Never point an import at a preserved legacy database.

Before any import into an existing database, pause edits, export a full backup outside the web root and verify a restore on another instance. For example, set DB, PORT and DB_USER in your shell, then run the following from the project root.

```sh
umask 077
mysqldump -h 127.0.0.1 -P "$PORT" -u "$DB_USER" -p --single-transaction --no-tablespaces --skip-add-drop-table "$DB" > "$HOME/outfique-$(date +%Y%m%d-%H%M%S).sql"
```

## Fresh installation

Import these files in order from phpMyAdmin, selecting your target after the first file. Disable partial imports and stop on any error. Use a new connection for each complete script. The expansion needs permission to create temporary tables.

| Step | File relative to database/ | Result |
|---|---|---|
| 1 | schema/01_create_database.sql | Creates and selects the database |
| 2 | schema/02_create_users.sql | Accounts and addresses |
| 3 | schema/03_create_catalog.sql | Shared catalog and inventory |
| 4 | schema/04_create_coupons.sql | Coupons |
| 5 | schema/05_create_orders.sql | Orders, items and status history |
| 6 | seeds/01_categories.sql | Categories |
| 7 | seeds/02_sizes.sql | Original sizes |
| 8 | seeds/03_colors.sql | Original colors |
| 9 | seeds/04_sample_products.sql | 14 products, 150 variants, 4 photos |
| 10 | seeds/05_catalog_expansion.sql | Adds 41 products and 346 variants |
| 11 | seeds/06_catalog_images.sql | Adds 51 image associations |

The empty review and contact schema placeholders require no import. The sample data does not include customer accounts, orders or coupons.

## Existing development database

### Upgrade an existing cash-only orders table

Fresh installations already include both methods in `schema/05_create_orders.sql`. Existing installations need the migration because CREATE TABLE IF NOT EXISTS skips existing tables.

1. Stop checkout activity. Back up the database outside the repository and web root. For example, from the MySQL tools directory, substitute your own database administrator and a new private output path. The password prompt avoids recording a password in shell history.

```text
mysqldump -u USER -p --single-transaction --routines --events --triggers --no-tablespaces --set-gtid-purged=OFF --result-file=PRIVATE_PATH.sql clothing_store_db
```

2. Restore that backup into a new isolated database first. Verify that the dump has no USE or CREATE DATABASE statements pointing back to the live database. Select the restored database in phpMyAdmin and run these checks before and after migration.

```sql
SELECT DATABASE();
SHOW CREATE TABLE orders;
SELECT payment_method, payment_status, COUNT(*) AS orders_count, SUM(total) AS total
FROM orders GROUP BY payment_method, payment_status;
```

3. If payment_method is already ENUM('cash_on_delivery','card') with cash_on_delivery as the default, skip the migration. Only proceed for the original non-null ENUM('cash_on_delivery') with the same default. Stop for any other definition.
4. With the restored database selected, import [01_card_payment.sql](migrations/01_card_payment.sql). It extends only orders.payment_method. Check the new enum, unchanged payment_status, rows, totals and foreign keys. MySQL DDL commits implicitly. Do not remove the card value after card orders exist.
5. After a successful rehearsal, select clothing_store_db explicitly, repeat the checks and import the same migration once. Verify the results before enabling checkout. If any check fails, stop and keep the backup. Never rerun seeds as part of this migration.

The card option is an educational simulation. Use the Visa, Mastercard or Test decline buttons to fill the designated samples. Never enter real payment details. The server accepts a single-use scenario token scoped to the current customer and checkout for ten minutes. No payment gateway is connected. A simulated approval records card and paid. Cash remains unpaid until delivery.

## Local access and verification

## Verify before changing the sample data

Keep all [55 image files](../docs/catalog-image-manifest.csv) under public/assets/images/ with exact capitalization, plus category-women.jpg for the homepage. SQL registers paths only. The brown trouser uses trousers.PNG and the blazer uses blazer.PNG.

```sql
SELECT c.slug, COUNT(DISTINCT p.id) AS products, COUNT(v.id) AS variants, SUM(v.stock_quantity) AS units
FROM categories c JOIN products p ON p.category_id=c.id
JOIN product_variants v ON v.product_id=p.id GROUP BY c.slug;
SELECT COUNT(*), COUNT(DISTINCT product_id), COUNT(DISTINCT image_path), SUM(is_primary)
FROM product_images;
```

Expect 13 tables and 13 foreign keys. Women, Men and Kids each have 15 products and 158 variants. Accessories has 10 products and 22 variants. All four image counts should equal 55. Run `php tests/catalog/catalog_smoke.php` from the project root. See [README](../README.md) for browser checks.
