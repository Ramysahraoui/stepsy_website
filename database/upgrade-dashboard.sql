-- Only for a shop installed before refused parcels, private notes and promo codes.
-- Import it once in phpMyAdmin; importing it again does no harm.
-- It adds two tables, two columns and one order status. Nothing existing is changed or removed.

SET NAMES utf8mb4;

-- Notes belong to a phone number, so they also work for women who order without an account.
CREATE TABLE IF NOT EXISTS customer_notes (
    phone VARCHAR(20) PRIMARY KEY,
    note TEXT NOT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS promo_codes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,
    kind ENUM('percent','amount','delivery') NOT NULL,
    value DECIMAL(10,2) NOT NULL DEFAULT 0,
    min_subtotal DECIMAL(10,2) NOT NULL DEFAULT 0,
    max_uses INT UNSIGNED NULL,
    once_per_phone TINYINT(1) NOT NULL DEFAULT 1,
    ends_on DATE NULL, -- last day it works
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE orders MODIFY status ENUM('Pending','Confirmed','Shipped','Delivered','Cancelled','Refused') NOT NULL DEFAULT 'Pending';

-- The columns are only added when they are missing.
SET @missing = (SELECT COUNT(*) = 0 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'orders' AND column_name = 'discount');
SET @change = IF(@missing, 'ALTER TABLE orders
    ADD COLUMN promo_code VARCHAR(20) NOT NULL DEFAULT '''' AFTER delivery_fee,
    ADD COLUMN discount DECIMAL(10,2) NOT NULL DEFAULT 0 AFTER promo_code', 'DO 0');
PREPARE upgrade FROM @change;
EXECUTE upgrade;
DEALLOCATE PREPARE upgrade;
