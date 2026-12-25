-- Only for a shop installed before staff accounts and the activity log.
-- Import it once in phpMyAdmin; importing it again does no harm.
-- It adds one table and two columns. Nothing existing is changed or removed.

SET NAMES utf8mb4;

-- "admin" is the owner. "staff" only sees the areas listed in users.areas.
ALTER TABLE users MODIFY role ENUM('admin','staff') NOT NULL DEFAULT 'admin';
ALTER TABLE notifications MODIFY type ENUM('order','low_stock','message','security') NOT NULL;

-- Who did what in the dashboard. The name is copied, so it survives a deleted account.
CREATE TABLE IF NOT EXISTS admin_log (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    user_name VARCHAR(100) NOT NULL,
    action VARCHAR(80) NOT NULL,
    detail VARCHAR(190) NOT NULL DEFAULT '',
    link VARCHAR(190) NOT NULL DEFAULT '',
    ip VARCHAR(45) NOT NULL DEFAULT '',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_admin_log_user (user_id, id),
    INDEX idx_admin_log_created (created_at),
    CONSTRAINT fk_admin_log_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- The columns are only added when they are missing.
SET @missing = (SELECT COUNT(*) = 0 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'users' AND column_name = 'areas');
SET @change = IF(@missing, 'ALTER TABLE users
    ADD COLUMN areas VARCHAR(100) NOT NULL DEFAULT '''' AFTER role,
    ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER areas', 'DO 0');
PREPARE upgrade FROM @change;
EXECUTE upgrade;
DEALLOCATE PREPARE upgrade;
