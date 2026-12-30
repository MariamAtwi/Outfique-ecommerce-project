USE clothing_store_db;

INSERT IGNORE INTO categories (name, slug)
VALUES
    ('Men', 'men'),
    ('Women', 'women'),
    ('Kids', 'kids'),
    ('Accessories', 'accessories');
INSERT INTO colors (name, hex_code) VALUES
('Burgundy','#702F3E'),('Beige','#D8CBBE'),('Black','#1C1C1C'),('White','#FFFFFF');
