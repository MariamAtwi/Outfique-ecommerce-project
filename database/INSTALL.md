# OUTFIQUE development database

Use MySQL 8.0.16 or newer with InnoDB and PHP 8.2+ with PDO MySQL and mbstring. Use the application, images and SQL from the same checkout. Never import sample data into production.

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

Compare SHOW CREATE TABLE output with the shared definitions first. CREATE TABLE IF NOT EXISTS cannot upgrade older layouts. Stop if products use price instead of base_price, required slugs or SKUs are missing, or referenced IDs differ from INT UNSIGNED. Arrange a separate data-preserving migration for those cases.

- For matching account and catalog tables missing coupons or orders, run only missing schema steps 4 and 5 in order. Check existing partial tables first. MySQL DDL can commit immediately.
- For the shared 14-product baseline run only steps 10 and 11. For an expanded catalog missing photos run step 11 only. These two seeds use the selected database and can be repeated sequentially. Do not run concurrent imports. Step 10 leaves existing product slugs and their inventory alone. Step 11 skips products with images and paths already assigned. Neither script repairs conflicting custom records.
- For an already complete installation, run verification only. Do not replay the baseline to reset inventory.

Example for steps 10 and 11 from the project root after checking the connection and backup:

```sh
mysql -h 127.0.0.1 -P "$PORT" -u "$DB_USER" -p "$DB" < database/seeds/05_catalog_expansion.sql &&
mysql -h 127.0.0.1 -P "$PORT" -u "$DB_USER" -p "$DB" < database/seeds/06_catalog_images.sql
```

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
