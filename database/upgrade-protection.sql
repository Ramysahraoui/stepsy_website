-- Only for a shop installed before the limits on fake orders and the sign-in code.
-- Import it once in phpMyAdmin; importing it again does no harm.
-- It adds one column to orders and three to users. Nothing existing is changed or removed.

SET NAMES utf8mb4;

-- Which connection an order came from, as a short code that cannot be read back as an address.
SET @missing = (SELECT COUNT(*) = 0 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'orders' AND column_name = 'origin');
SET @change = IF(@missing, 'ALTER TABLE orders
    ADD COLUMN origin CHAR(16) NOT NULL DEFAULT '''',
    ADD INDEX idx_orders_origin (origin, created_at)', 'DO 0');
PREPARE upgrade FROM @change;
EXECUTE upgrade;
DEALLOCATE PREPARE upgrade;

-- The code from a phone app, asked after the password.
SET @missing = (SELECT COUNT(*) = 0 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'users' AND column_name = 'totp_secret');
SET @change = IF(@missing, 'ALTER TABLE users
    ADD COLUMN totp_secret VARCHAR(64) NOT NULL DEFAULT '''',
    ADD COLUMN totp_step BIGINT UNSIGNED NOT NULL DEFAULT 0,
    ADD COLUMN recovery_codes VARCHAR(1000) NOT NULL DEFAULT ''''', 'DO 0');
PREPARE upgrade FROM @change;
EXECUTE upgrade;
DEALLOCATE PREPARE upgrade;
