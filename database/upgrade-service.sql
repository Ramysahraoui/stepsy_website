-- Only for a shop installed before the wishlist, the waiting list, gift wrapping and private collections.
-- Import it once in phpMyAdmin, after upgrade-collections.sql; importing it again does no harm.
-- It adds two tables and five columns. Nothing existing is changed or removed.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS wishlist_items (
    customer_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (customer_id, product_id),
    CONSTRAINT fk_wish_customer FOREIGN KEY (customer_id) REFERENCES customers (id) ON DELETE CASCADE,
    CONSTRAINT fk_wish_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Women waiting for a sold-out size. The row, and the phone number with it, is deleted once she has been told.
CREATE TABLE IF NOT EXISTS stock_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    variant_id INT UNSIGNED NOT NULL,
    phone VARCHAR(20) NOT NULL,
    locale CHAR(2) NOT NULL DEFAULT 'fr',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_stock_request (variant_id, phone),
    CONSTRAINT fk_request_variant FOREIGN KEY (variant_id) REFERENCES product_variants (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- The columns are only added when they are missing.
SET @missing = (SELECT COUNT(*) = 0 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'orders' AND column_name = 'gift_fee');
SET @change = IF(@missing, 'ALTER TABLE orders
    ADD COLUMN gift_wrap TINYINT(1) NOT NULL DEFAULT 0 AFTER delivery_fee,
    ADD COLUMN gift_message VARCHAR(300) NOT NULL DEFAULT '''' AFTER gift_wrap,
    ADD COLUMN gift_fee DECIMAL(10,2) NOT NULL DEFAULT 0 AFTER gift_message,
    ADD COLUMN discreet TINYINT(1) NOT NULL DEFAULT 0 AFTER gift_fee', 'DO 0');
PREPARE upgrade FROM @change;
EXECUTE upgrade;
DEALLOCATE PREPARE upgrade;

SET @missing = (SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'collections') = 1
    AND (SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'collections' AND column_name = 'is_private') = 0;
SET @change = IF(@missing, 'ALTER TABLE collections ADD COLUMN is_private TINYINT(1) NOT NULL DEFAULT 0 AFTER is_active', 'DO 0');
PREPARE upgrade FROM @change;
EXECUTE upgrade;
DEALLOCATE PREPARE upgrade;
