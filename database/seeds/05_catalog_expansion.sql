-- MySQL 8. Select the target database first. Requires the shared catalog and seeds 01–04.
-- Run in a separate connection with stop-on-error. Only session-local staging tables are created.
CREATE TEMPORARY TABLE outfique_edit (
    category VARCHAR(32), name VARCHAR(150), slug VARCHAR(191) PRIMARY KEY,
    base_price DECIMAL(10,2), sale_price DECIMAL(10,2), featured BOOLEAN,
    primary_color VARCHAR(50), second_color VARCHAR(50), half_stock BOOLEAN,
    accessory_stock INT, description TEXT, is_new BOOLEAN DEFAULT FALSE
) ENGINE=InnoDB;

INSERT INTO outfique_edit
(category,name,slug,base_price,sale_price,featured,primary_color,second_color,half_stock,accessory_stock,description)
VALUES
('women', 'The Satin Midi Dress', 'the-satin-midi-dress', 158, 129, 1, 'Burgundy', 'Black', 0, NULL,
 'A fluid satin midi dress with a softly draped neckline and a bias-cut silhouette that moves effortlessly from day to evening.'),
('women', 'The Cashmere Cardigan', 'the-cashmere-cardigan', 145, NULL, 0, 'Ivory', 'Espresso', 0, NULL,
 'A luxurious cashmere cardigan with a relaxed fit, delicate ribbed edges and understated tonal buttons.'),
('women', 'The Pleated Midi Skirt', 'the-pleated-midi-skirt', 110, NULL, 0, 'Beige', 'Black', 0, NULL,
 'A high-waisted midi skirt with precise accordion pleats and a graceful, flowing silhouette.'),
('women', 'The Silk Blouse', 'the-silk-blouse', 118, NULL, 0, 'Ivory', 'Burgundy', 0, NULL,
 'A lightweight silk blouse featuring a refined collar, concealed button fastening and softly gathered cuffs.'),
('women', 'The Heritage Trench', 'the-heritage-trench', 245, 199, 1, 'Beige', 'Espresso', 1, NULL,
 'A timeless double-breasted trench coat with a detachable belt, storm flap and softly structured shoulders.'),
('women', 'The Wide-Leg Denim', 'the-wide-leg-denim', 95, NULL, 0, 'Blue', 'Black', 0, NULL,
 'High-rise denim with a sculpted waist and a generous wide-leg cut for a contemporary, elongated silhouette.'),
('women', 'The Ribbed Knit Top', 'the-ribbed-knit-top', 58, NULL, 0, 'Ivory', 'Espresso', 0, NULL,
 'A finely ribbed knit top with a clean neckline and a flattering, close-fitting silhouette.'),
('women', 'The Tailored Waistcoat', 'the-tailored-waistcoat', 105, NULL, 0, 'Beige', 'Black', 0, NULL,
 'A structured sleeveless waistcoat with a defined waist, tonal buttons and a clean V-neckline.'),
('women', 'The Linen Palazzo', 'the-linen-palazzo', 115, 89, 0, 'Ivory', 'Oat', 0, NULL,
 'Lightweight linen trousers with a flowing wide-leg silhouette, a high waist and subtle front pleats.'),
('women', 'The Wrap Maxi Dress', 'the-wrap-maxi-dress', 175, NULL, 0, 'Navy', 'Burgundy', 0, NULL,
 'A sweeping maxi dress with an adjustable wrap waist, softly gathered sleeves and an elegant drape.'),
('women', 'The Double-Faced Wool Coat', 'the-double-faced-wool-coat', 285, NULL, 0, 'Espresso', 'Gray', 1, NULL,
 'A beautifully structured wool coat with generous lapels, a relaxed shoulder and a removable self-tie belt.'),
('men', 'The Milan Blazer', 'the-milan-blazer', 198, 159, 1, 'Navy', 'Black', 0, NULL,
 'A contemporary single-breasted blazer with a softly structured shoulder, notch lapels and a refined tailored fit.'),
('men', 'The Merino Polo', 'the-merino-polo', 92, NULL, 0, 'Espresso', 'Navy', 0, NULL,
 'A fine-gauge merino wool polo with a soft collar, clean button placket and understated ribbed detailing.'),
('men', 'The Oxford Shirt', 'the-oxford-shirt', 78, NULL, 0, 'White', 'Blue', 0, NULL,
 'A crisp Oxford cotton shirt with a button-down collar and a comfortable, precisely balanced fit.'),
('men', 'The Relaxed Chino', 'the-relaxed-chino', 98, 79, 0, 'Beige', 'Navy', 0, NULL,
 'Relaxed cotton chinos featuring a tapered leg, concealed fastening and clean pressed creases.'),
('men', 'The Suede Jacket', 'the-suede-jacket', 275, NULL, 0, 'Espresso', 'Beige', 1, NULL,
 'A supple suede jacket with a minimalist collar, understated hardware and a timeless straight silhouette.'),
('men', 'The Fine Knit Crewneck', 'the-fine-knit-crewneck', 105, NULL, 0, 'Ivory', 'Gray', 0, NULL,
 'A lightweight crewneck sweater with a smooth knit finish, ribbed trims and a refined everyday fit.'),
('men', 'The Straight Denim', 'the-straight-denim', 99, NULL, 0, 'Blue', 'Black', 0, NULL,
 'Straight-leg denim with a clean wash, classic five-pocket construction and understated tonal stitching.'),
('men', 'The Linen Resort Shirt', 'the-linen-resort-shirt', 85, 69, 0, 'Ivory', 'Oat', 0, NULL,
 'A breathable linen shirt with a relaxed open collar and short sleeves, designed for warm-weather dressing.'),
('men', 'The Quarter-Zip Knit', 'the-quarter-zip-knit', 125, NULL, 1, 'Navy', 'Espresso', 0, NULL,
 'A textured knit pullover with a polished quarter-zip neckline and a comfortable, layered silhouette.'),
('men', 'The Quilted Gilet', 'the-quilted-gilet', 145, NULL, 0, 'Black', 'Navy', 0, NULL,
 'A lightweight quilted vest with a stand collar, discreet pockets and a streamlined silhouette.'),
('men', 'The Tailored Short', 'the-tailored-short', 72, NULL, 0, 'Beige', 'Black', 0, NULL,
 'Tailored cotton shorts with a structured waistband, subtle pleats and a clean above-the-knee length.'),
('kids', 'Kids Cable Knit Cardigan', 'kids-cable-knit-cardigan', 58, 45, 1, 'Ivory', 'Beige', 0, NULL,
 'A soft cable-knit cardigan with rounded buttons and ribbed edges, perfect for gentle layering.'),
('kids', 'Kids Linen Shirt', 'kids-linen-shirt', 42, NULL, 0, 'White', 'Oat', 0, NULL,
 'A lightweight linen shirt with a relaxed collar and comfortable sleeves for warm afternoons.'),
('kids', 'Kids Pleated Skirt', 'kids-pleated-skirt', 39, NULL, 0, 'Navy', 'Burgundy', 0, NULL,
 'A neatly pleated skirt with a comfortable waistband and a playful, easy-moving silhouette.'),
('kids', 'Kids Cotton Joggers', 'kids-cotton-joggers', 36, NULL, 0, 'Gray', 'Navy', 0, NULL,
 'Soft cotton joggers with an elasticated waist, practical side pockets and gently tapered cuffs.'),
('kids', 'Kids Quilted Jacket', 'kids-quilted-jacket', 78, 62, 0, 'Navy', 'Beige', 0, NULL,
 'A lightweight padded jacket with soft quilting, a protective high collar and an easy zip fastening.'),
('kids', 'Kids Polo Shirt', 'kids-polo-shirt', 32, NULL, 0, 'White', 'Navy', 0, NULL,
 'A breathable cotton polo with a classic collar and a comfortable fit for everyday adventures.'),
('kids', 'Kids Corduroy Trousers', 'kids-corduroy-trousers', 48, NULL, 0, 'Espresso', 'Beige', 0, NULL,
 'Soft corduroy trousers with a relaxed straight leg, adjustable waistband and practical pockets.'),
('kids', 'Kids Hooded Sweatshirt', 'kids-hooded-sweatshirt', 46, NULL, 0, 'Oat', 'Gray', 0, NULL,
 'A cozy brushed cotton sweatshirt with a soft-lined hood and a roomy front pocket.'),
('kids', 'Kids Ruffle Dress', 'kids-ruffle-dress', 65, NULL, 0, 'Ivory', 'Burgundy', 0, NULL,
 'A softly gathered dress with delicate ruffle detailing and a comfortable, flowing skirt.'),
('kids', 'Kids Summer Shorts', 'kids-summer-shorts', 34, NULL, 0, 'Beige', 'Blue', 0, NULL,
 'Lightweight cotton shorts with an elasticated waist and a relaxed fit for sunny days.'),
('kids', 'Kids Teddy Coat', 'kids-teddy-coat', 95, NULL, 0, 'Ivory', 'Espresso', 1, NULL,
 'A warm teddy-textured coat with a rounded collar, soft lining and generous front pockets.'),
('accessories', 'The Atelier Tote', 'the-atelier-tote', 185, 149, 1, 'Espresso', 'Black', 0, 10,
 'A structured leather tote with elongated handles, a spacious interior and an understated architectural silhouette.'),
('accessories', 'The Mini Crossbody', 'the-mini-crossbody', 125, NULL, 0, 'Burgundy', 'Ivory', 0, 12,
 'A compact crossbody bag with a sculpted flap, adjustable strap and discreet polished hardware.'),
('accessories', 'The Silk Square Scarf', 'the-silk-square-scarf', 65, NULL, 0, 'Burgundy', 'Navy', 0, 18,
 'A lightweight silk square scarf with a refined border motif and a smooth, lustrous finish.'),
('accessories', 'The Riviera Sunglasses', 'the-riviera-sunglasses', 98, 79, 0, 'Black', 'Espresso', 0, 15,
 'Sculpted sunglasses with softly angular frames and subtly tinted lenses for a polished finishing touch.'),
('accessories', 'The Leather Cardholder', 'the-leather-cardholder', 58, NULL, 0, 'Black', 'Burgundy', 0, 20,
 'A slim leather cardholder with precisely finished edges and multiple card compartments.'),
('accessories', 'The Cashmere Scarf', 'the-cashmere-scarf', 95, NULL, 0, 'Beige', 'Gray', 0, 12,
 'A generously proportioned cashmere scarf with a soft brushed finish and delicate fringed edges.'),
('accessories', 'The Signature Hoop Earrings', 'the-signature-hoop-earrings', 55, NULL, 0, 'Gold', 'Silver', 0, 20,
 'Sculptural hoop earrings with a smooth polished finish and a lightweight everyday silhouette.'),
('accessories', 'The Minimal Chain Necklace', 'the-minimal-chain-necklace', 75, NULL, 0, 'Gold', 'Silver', 0, 16,
 'A delicate chain necklace with a subtle reflective finish, designed for understated styling or layering.');

CREATE TEMPORARY TABLE outfique_fit (
    category VARCHAR(32), size_name VARCHAR(30), units INT, PRIMARY KEY(category, size_name)
) ENGINE=InnoDB;
INSERT INTO outfique_fit VALUES
('women','XS',6),('women','S',12),('women','M',16),('women','L',12),('women','XL',6),
('men','S',7),('men','M',14),('men','L',14),('men','XL',10),('men','XXL',5),
('kids','4Y',8),('kids','6Y',12),('kids','8Y',14),('kids','10Y',12),('kids','12Y',8),
('accessories','One Size',0);

START TRANSACTION;

-- Existing slugs belong to their current owners, including their variant selections.
UPDATE outfique_edit e LEFT JOIN products p ON p.slug=e.slug SET e.is_new=(p.id IS NULL);

INSERT INTO sizes (name, sort_order)
SELECT f.size_name, 7 + CAST(REPLACE(f.size_name,'Y','') AS UNSIGNED) DIV 2
FROM outfique_fit f LEFT JOIN sizes s ON s.name=f.size_name
WHERE f.category='kids' AND s.id IS NULL ORDER BY 2;

INSERT INTO colors (name, hex_code)
SELECT palette.name, palette.hex_code FROM (
    SELECT 'Gold' AS name, '#C5A46D' AS hex_code UNION ALL SELECT 'Silver', '#B9BDC2'
) palette LEFT JOIN colors c ON c.name=palette.name WHERE c.id IS NULL;

INSERT INTO products (category_id,name,slug,description,base_price,sale_price,is_featured)
SELECT c.id,e.name,e.slug,e.description,e.base_price,e.sale_price,e.featured
FROM outfique_edit e LEFT JOIN categories c ON c.slug=e.category
WHERE e.is_new ORDER BY e.category,e.slug;

INSERT INTO product_variants (product_id,size_id,color_id,sku,stock_quantity)
SELECT p.id,s.id,c.id,CONCAT('P',p.id,'-S',s.id,'-C',c.id),
       COALESCE(e.accessory_stock,IF(e.half_stock,CEIL(f.units/2),f.units))
FROM outfique_edit e
JOIN products p ON p.slug=e.slug
JOIN outfique_fit f ON f.category=e.category
CROSS JOIN (SELECT 1 AS position_no UNION ALL SELECT 2) shade
LEFT JOIN sizes s ON s.name=f.size_name
LEFT JOIN colors c ON c.name=IF(shade.position_no=1,e.primary_color,e.second_color)
WHERE e.is_new
ORDER BY p.id,shade.position_no,s.sort_order;

COMMIT;
DROP TEMPORARY TABLE outfique_edit, outfique_fit;
