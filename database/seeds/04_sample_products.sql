USE clothing_store_db;

INSERT INTO products
(category_id, name, description, price, is_bestseller)
VALUES

-- WOMEN
(
    (SELECT id FROM categories WHERE slug = 'women'),
    'The Sculpted Blazer',
    'Elegant tailored blazer with a structured silhouette.',
    168.00, TRUE
),
(
    (SELECT id FROM categories WHERE slug = 'women'),
    'The Column Trouser',
    'High-waisted tailored trousers.',
    128.00, TRUE
),
(
    (SELECT id FROM categories WHERE slug = 'women'),
    'The Soft Drape Knit',
    'Soft and comfortable premium knitwear.',
    98.00, FALSE
),
(
    (SELECT id FROM categories WHERE slug = 'women'),
    'Classic T-Shirt',
    'Minimal cotton T-shirt for everyday wear.',
    35.00, FALSE
),

-- MEN
(
    (SELECT id FROM categories WHERE slug = 'men'),
    'Classic Shirt',
    'Timeless cotton button-up shirt.',
    65.00, TRUE
),
(
    (SELECT id FROM categories WHERE slug = 'men'),
    'Tailored Trousers',
    'Modern straight-leg trousers.',
    89.00, FALSE
),
(
    (SELECT id FROM categories WHERE slug = 'men'),
    'Essential T-Shirt',
    'Premium everyday cotton T-shirt.',
    39.00, FALSE
),
(
    (SELECT id FROM categories WHERE slug = 'men'),
    'Wool Coat',
    'Elegant wool coat with a tailored fit.',
    195.00, TRUE
),

-- KIDS
(
    (SELECT id FROM categories WHERE slug = 'kids'),
    'Kids Cotton T-Shirt',
    'Comfortable cotton T-shirt for children.',
    25.00, FALSE
),
(
    (SELECT id FROM categories WHERE slug = 'kids'),
    'Kids Denim Jeans',
    'Classic and comfortable denim jeans.',
    45.00, TRUE
),
(
    (SELECT id FROM categories WHERE slug = 'kids'),
    'Kids Knit Sweater',
    'Soft knit sweater for everyday wear.',
    49.00, FALSE
),
(
    (SELECT id FROM categories WHERE slug = 'kids'),
    'Kids Casual Dress',
    'Elegant and comfortable casual dress.',
    55.00, FALSE
),

-- ACCESSORIES
(
    (SELECT id FROM categories WHERE slug = 'accessories'),
    'The Fold Shoulder Bag',
    'Elegant burgundy shoulder bag.',
    148.00, TRUE
),
(
    (SELECT id FROM categories WHERE slug = 'accessories'),
    'Classic Belt',
    'Minimal leather belt with a classic buckle.',
    45.00, FALSE
);
-- Product Images

INSERT INTO product_images
(product_id, image_path, is_primary)
VALUES
(
    (SELECT id FROM products
     WHERE name = 'The Sculpted Blazer'),
    'assets/images/blazer.PNG',
    TRUE
),
(
    (SELECT id FROM products
     WHERE name = 'The Column Trouser'),
    'assets/images/trousers.PNG',
    TRUE
),
(
    (SELECT id FROM products
     WHERE name = 'The Soft Drape Knit'),
    'assets/images/knit.PNG',
    TRUE
),
(
    (SELECT id FROM products
     WHERE name = 'The Fold Shoulder Bag'),
    'assets/images/bag.PNG',
    TRUE
);
-- Clothing Product Variants

INSERT IGNORE INTO product_variants
(product_id, size_id, color_id, stock_quantity)

SELECT p.id, s.id, c.id, 20
FROM products p
CROSS JOIN sizes s
CROSS JOIN colors c
JOIN categories cat ON cat.id = p.category_id

WHERE cat.slug IN ('women', 'men', 'kids')
AND s.name IN ('S', 'M', 'L', 'XL')
AND c.name IN ('Black', 'White', 'Burgundy');

-- Accessories Product Variants

INSERT IGNORE INTO product_variants
(product_id, size_id, color_id, stock_quantity)

SELECT p.id, s.id, c.id, 15
FROM products p
CROSS JOIN sizes s
CROSS JOIN colors c
JOIN categories cat ON cat.id = p.category_id

WHERE cat.slug = 'accessories'
AND s.name = 'One Size'
AND c.name IN ('Black', 'Burgundy', 'Beige');