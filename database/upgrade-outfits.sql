-- Only for a shop installed before outfits and the fabric block on product pages.
-- Import it once in phpMyAdmin; importing it again does no harm.
-- It adds one table and three columns. Nothing existing is changed or removed.

SET NAMES utf8mb4;

-- What the owner chose to go with a product, in her order.
CREATE TABLE IF NOT EXISTS product_matches (
    product_id INT UNSIGNED NOT NULL,
    match_id INT UNSIGNED NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    PRIMARY KEY (product_id, match_id),
    INDEX idx_match (match_id),
    CONSTRAINT fk_match_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE,
    CONSTRAINT fk_match_match FOREIGN KEY (match_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- The columns are only added when they are missing.
SET @missing = (SELECT COUNT(*) = 0 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'products' AND column_name = 'look_image');
SET @change = IF(@missing, 'ALTER TABLE products
    ADD COLUMN fabric_note VARCHAR(1200) NOT NULL DEFAULT '''' AFTER care,
    ADD COLUMN fabric_image VARCHAR(255) NULL AFTER fabric_note,
    ADD COLUMN look_image VARCHAR(255) NULL AFTER fabric_image', 'DO 0');
PREPARE upgrade FROM @change;
EXECUTE upgrade;
DEALLOCATE PREPARE upgrade;
