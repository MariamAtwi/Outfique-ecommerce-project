-- MySQL 8+. Select the intended database first. No data backfill is needed.
-- INPLACE permits appending the new enum value without reordering old values.
ALTER TABLE orders
    MODIFY COLUMN payment_method ENUM('cash_on_delivery','card')
        NOT NULL DEFAULT 'cash_on_delivery',
    ALGORITHM=INPLACE, LOCK=NONE;
