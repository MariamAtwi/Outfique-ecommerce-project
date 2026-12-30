USE clothing_store_db;

INSERT IGNORE INTO sizes (name)
VALUES
    ('XS'),
    ('S'),
    ('M'),
    ('L'),
    ('XL'),
    ('XXL'),
    ('One Size');
INSERT INTO sizes (name, sort_order) VALUES
('XS',1),('S',2),('M',3),('L',4),('XL',5),('One Size',6);
