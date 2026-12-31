-- Run after 05_catalog_expansion.sql in the selected development database.
-- The four original photographs belong to seed 04. Keep any existing image
-- assignments, including administrator uploads. No IDs or database names assumed.
INSERT INTO product_images (product_id, image_path, alt_text, is_primary, sort_order)
SELECT p.id, photo.image_path, p.name, 1, 0
FROM (
    SELECT 'classic-t-shirt' AS slug, 'assets/images/women-classic-t-shirt.jpg' AS image_path
    UNION ALL
    SELECT 'the-satin-midi-dress' AS slug, 'assets/images/women-satin-midi-dress.jpg' AS image_path
    UNION ALL
    SELECT 'the-cashmere-cardigan' AS slug, 'assets/images/women-cashmere-cardigan.jpg' AS image_path
    UNION ALL
    SELECT 'the-pleated-midi-skirt' AS slug, 'assets/images/women-pleated-midi-skirt.jpg' AS image_path
    UNION ALL
    SELECT 'the-silk-blouse' AS slug, 'assets/images/women-silk-blouse.jpg' AS image_path
    UNION ALL
    SELECT 'the-heritage-trench' AS slug, 'assets/images/women-heritage-trench.jpg' AS image_path
    UNION ALL
    SELECT 'the-wide-leg-denim' AS slug, 'assets/images/women-wide-leg-denim.jpg' AS image_path
    UNION ALL
    SELECT 'the-ribbed-knit-top' AS slug, 'assets/images/women-ribbed-knit-top.jpg' AS image_path
    UNION ALL
    SELECT 'the-tailored-waistcoat' AS slug, 'assets/images/women-tailored-waistcoat.jpg' AS image_path
    UNION ALL
    SELECT 'the-linen-palazzo' AS slug, 'assets/images/women-linen-palazzo.jpg' AS image_path
    UNION ALL
    SELECT 'the-wrap-maxi-dress' AS slug, 'assets/images/women-wrap-maxi-dress.jpg' AS image_path
    UNION ALL
    SELECT 'the-double-faced-wool-coat' AS slug, 'assets/images/women-double-faced-wool-coat.jpg' AS image_path
    UNION ALL
    SELECT 'classic-shirt' AS slug, 'assets/images/men-classic-shirt.jpg' AS image_path
    UNION ALL
    SELECT 'tailored-trousers' AS slug, 'assets/images/men-tailored-trousers.jpg' AS image_path
    UNION ALL
    SELECT 'essential-t-shirt' AS slug, 'assets/images/men-essential-t-shirt.jpg' AS image_path
    UNION ALL
    SELECT 'wool-coat' AS slug, 'assets/images/men-wool-coat.jpg' AS image_path
    UNION ALL
    SELECT 'the-milan-blazer' AS slug, 'assets/images/men-milan-blazer.jpg' AS image_path
    UNION ALL
    SELECT 'the-merino-polo' AS slug, 'assets/images/men-merino-polo.jpg' AS image_path
    UNION ALL
    SELECT 'the-oxford-shirt' AS slug, 'assets/images/men-oxford-shirt.jpg' AS image_path
    UNION ALL
    SELECT 'the-relaxed-chino' AS slug, 'assets/images/men-relaxed-chino.jpg' AS image_path
    UNION ALL
    SELECT 'the-suede-jacket' AS slug, 'assets/images/men-suede-jacket.jpg' AS image_path
    UNION ALL
    SELECT 'the-fine-knit-crewneck' AS slug, 'assets/images/men-fine-knit-crewneck.jpg' AS image_path
    UNION ALL
    SELECT 'the-straight-denim' AS slug, 'assets/images/men-straight-denim.jpg' AS image_path
    UNION ALL
    SELECT 'the-linen-resort-shirt' AS slug, 'assets/images/men-linen-resort-shirt.jpg' AS image_path
    UNION ALL
    SELECT 'the-quarter-zip-knit' AS slug, 'assets/images/men-quarter-zip-knit.jpg' AS image_path
    UNION ALL
    SELECT 'the-quilted-gilet' AS slug, 'assets/images/men-quilted-gilet.jpg' AS image_path
    UNION ALL
    SELECT 'the-tailored-short' AS slug, 'assets/images/men-tailored-short.jpg' AS image_path
    UNION ALL
    SELECT 'kids-cotton-t-shirt' AS slug, 'assets/images/kids-cotton-t-shirt.jpg' AS image_path
    UNION ALL
    SELECT 'kids-denim-jeans' AS slug, 'assets/images/kids-denim-jeans.jpg' AS image_path
    UNION ALL
    SELECT 'kids-knit-sweater' AS slug, 'assets/images/kids-knit-sweater.jpg' AS image_path
    UNION ALL
    SELECT 'kids-casual-dress' AS slug, 'assets/images/kids-casual-dress.jpg' AS image_path
    UNION ALL
    SELECT 'kids-cable-knit-cardigan' AS slug, 'assets/images/kids-cable-knit-cardigan.jpg' AS image_path
    UNION ALL
    SELECT 'kids-linen-shirt' AS slug, 'assets/images/kids-linen-shirt.jpg' AS image_path
    UNION ALL
    SELECT 'kids-pleated-skirt' AS slug, 'assets/images/kids-pleated-skirt.jpg' AS image_path
    UNION ALL
    SELECT 'kids-cotton-joggers' AS slug, 'assets/images/kids-cotton-joggers.jpg' AS image_path
    UNION ALL
    SELECT 'kids-quilted-jacket' AS slug, 'assets/images/kids-quilted-jacket.jpg' AS image_path
    UNION ALL
    SELECT 'kids-polo-shirt' AS slug, 'assets/images/kids-polo-shirt.jpg' AS image_path
    UNION ALL
    SELECT 'kids-corduroy-trousers' AS slug, 'assets/images/kids-corduroy-trousers.jpg' AS image_path
    UNION ALL
    SELECT 'kids-hooded-sweatshirt' AS slug, 'assets/images/kids-hooded-sweatshirt.jpg' AS image_path
    UNION ALL
    SELECT 'kids-ruffle-dress' AS slug, 'assets/images/kids-ruffle-dress.jpg' AS image_path
    UNION ALL
    SELECT 'kids-summer-shorts' AS slug, 'assets/images/kids-summer-shorts.jpg' AS image_path
    UNION ALL
    SELECT 'kids-teddy-coat' AS slug, 'assets/images/kids-teddy-coat.jpg' AS image_path
    UNION ALL
    SELECT 'classic-belt' AS slug, 'assets/images/accessories-classic-belt.jpg' AS image_path
    UNION ALL
    SELECT 'the-atelier-tote' AS slug, 'assets/images/accessories-atelier-tote.jpg' AS image_path
    UNION ALL
    SELECT 'the-mini-crossbody' AS slug, 'assets/images/accessories-mini-crossbody.jpg' AS image_path
    UNION ALL
    SELECT 'the-silk-square-scarf' AS slug, 'assets/images/accessories-silk-square-scarf.jpg' AS image_path
    UNION ALL
    SELECT 'the-riviera-sunglasses' AS slug, 'assets/images/accessories-riviera-sunglasses.jpg' AS image_path
    UNION ALL
    SELECT 'the-leather-cardholder' AS slug, 'assets/images/accessories-leather-cardholder.jpg' AS image_path
    UNION ALL
    SELECT 'the-cashmere-scarf' AS slug, 'assets/images/accessories-cashmere-scarf.jpg' AS image_path
    UNION ALL
    SELECT 'the-signature-hoop-earrings' AS slug, 'assets/images/accessories-signature-hoops.jpg' AS image_path
    UNION ALL
    SELECT 'the-minimal-chain-necklace' AS slug, 'assets/images/accessories-minimal-chain.jpg' AS image_path
) AS photo
JOIN products p ON p.slug = photo.slug
LEFT JOIN product_images current_image ON current_image.product_id = p.id
LEFT JOIN product_images assigned ON assigned.image_path = photo.image_path
WHERE current_image.id IS NULL AND assigned.id IS NULL
ORDER BY p.id;
