USE clothing_store_db;

-- Run after seeds 01 to 03. Safe to run more than once.
INSERT IGNORE INTO products (category_id, name, slug, description, base_price, sale_price, is_featured)
SELECT id, 'The Sculpted Blazer', 'the-sculpted-blazer', 'Elegant tailored blazer with a structured silhouette.', 168, 135.00, 1 FROM categories WHERE slug='women';
INSERT INTO product_images (product_id, image_path, alt_text, is_primary)
SELECT id, 'assets/images/blazer.PNG', name, 1 FROM products p WHERE slug='the-sculpted-blazer'
AND NOT EXISTS (SELECT 1 FROM product_images i WHERE i.product_id=p.id);
INSERT IGNORE INTO products (category_id, name, slug, description, base_price, sale_price, is_featured)
SELECT id, 'The Column Trouser', 'the-column-trouser', 'High-waisted tailored trousers.', 128, 99.00, 1 FROM categories WHERE slug='women';
INSERT INTO product_images (product_id, image_path, alt_text, is_primary)
SELECT id, 'assets/images/trousers.PNG', name, 1 FROM products p WHERE slug='the-column-trouser'
AND NOT EXISTS (SELECT 1 FROM product_images i WHERE i.product_id=p.id);
INSERT IGNORE INTO products (category_id, name, slug, description, base_price, is_featured)
SELECT id, 'The Soft Drape Knit', 'the-soft-drape-knit', 'Soft and comfortable premium knitwear.', 98, 0 FROM categories WHERE slug='women';
INSERT INTO product_images (product_id, image_path, alt_text, is_primary)
SELECT id, 'assets/images/knit.PNG', name, 1 FROM products p WHERE slug='the-soft-drape-knit'
AND NOT EXISTS (SELECT 1 FROM product_images i WHERE i.product_id=p.id);
INSERT IGNORE INTO products (category_id, name, slug, description, base_price, is_featured)
SELECT id, 'Classic T-Shirt', 'classic-t-shirt', 'Minimal cotton T-shirt for everyday wear.', 35, 0 FROM categories WHERE slug='women';
INSERT IGNORE INTO products (category_id, name, slug, description, base_price, is_featured)
SELECT id, 'Classic Shirt', 'classic-shirt', 'Timeless cotton button-up shirt.', 65, 1 FROM categories WHERE slug='men';
INSERT IGNORE INTO products (category_id, name, slug, description, base_price, is_featured)
SELECT id, 'Tailored Trousers', 'tailored-trousers', 'Modern straight-leg trousers.', 89, 0 FROM categories WHERE slug='men';
INSERT IGNORE INTO products (category_id, name, slug, description, base_price, is_featured)
SELECT id, 'Essential T-Shirt', 'essential-t-shirt', 'Premium everyday cotton T-shirt.', 39, 0 FROM categories WHERE slug='men';
INSERT IGNORE INTO products (category_id, name, slug, description, base_price, is_featured)
SELECT id, 'Wool Coat', 'wool-coat', 'Elegant wool coat with a tailored fit.', 195, 1 FROM categories WHERE slug='men';
INSERT IGNORE INTO products (category_id, name, slug, description, base_price, is_featured)
SELECT id, 'Kids Cotton T-Shirt', 'kids-cotton-t-shirt', 'Comfortable cotton T-shirt for children.', 25, 0 FROM categories WHERE slug='kids';
INSERT IGNORE INTO products (category_id, name, slug, description, base_price, is_featured)
SELECT id, 'Kids Denim Jeans', 'kids-denim-jeans', 'Classic and comfortable denim jeans.', 45, 1 FROM categories WHERE slug='kids';
INSERT IGNORE INTO products (category_id, name, slug, description, base_price, is_featured)
SELECT id, 'Kids Knit Sweater', 'kids-knit-sweater', 'Soft knit sweater for everyday wear.', 49, 0 FROM categories WHERE slug='kids';
INSERT IGNORE INTO products (category_id, name, slug, description, base_price, is_featured)
SELECT id, 'Kids Casual Dress', 'kids-casual-dress', 'Elegant and comfortable casual dress.', 55, 0 FROM categories WHERE slug='kids';
INSERT IGNORE INTO products (category_id, name, slug, description, base_price, is_featured)
SELECT id, 'The Fold Shoulder Bag', 'the-fold-shoulder-bag', 'Elegant burgundy shoulder bag.', 148, 1 FROM categories WHERE slug='accessories';
INSERT INTO product_images (product_id, image_path, alt_text, is_primary)
SELECT id, 'assets/images/bag.PNG', name, 1 FROM products p WHERE slug='the-fold-shoulder-bag'
AND NOT EXISTS (SELECT 1 FROM product_images i WHERE i.product_id=p.id);
INSERT IGNORE INTO products (category_id, name, slug, description, base_price, is_featured)
SELECT id, 'Classic Belt', 'classic-belt', 'Minimal leather belt with a classic buckle.', 45, 0 FROM categories WHERE slug='accessories';

INSERT IGNORE INTO product_variants (product_id, size_id, color_id, sku, stock_quantity)
SELECT p.id, s.id, c.id, CONCAT('P',p.id,'-S',s.id,'-C',c.id), 20
FROM products p JOIN categories cat ON cat.id=p.category_id
CROSS JOIN sizes s CROSS JOIN colors c
WHERE cat.slug <> 'accessories' AND p.slug IN (
    'the-sculpted-blazer',
    'the-column-trouser',
    'the-soft-drape-knit',
    'classic-t-shirt',
    'classic-shirt',
    'tailored-trousers',
    'essential-t-shirt',
    'wool-coat',
    'kids-cotton-t-shirt',
    'kids-denim-jeans',
    'kids-knit-sweater',
    'kids-casual-dress'
)
AND s.name IN ('S','M','L','XL') AND c.name IN ('Black','White','Burgundy');

INSERT IGNORE INTO product_variants (product_id, size_id, color_id, sku, stock_quantity)
SELECT p.id, s.id, c.id, CONCAT('P',p.id,'-S',s.id,'-C',c.id), 15
FROM products p JOIN categories cat ON cat.id=p.category_id
CROSS JOIN sizes s CROSS JOIN colors c
WHERE cat.slug = 'accessories' AND p.slug IN (
    'the-fold-shoulder-bag',
    'classic-belt'
)
AND s.name IN ('One Size') AND c.name IN ('Black','Burgundy','Beige');