-- Only for a shop installed before the French, Arabic and English versions. Run it once.
-- Your current texts are kept as the English version. Then open each product, category, banner
-- and article in the dashboard, write the main fields in French and add the Arabic ones.

SET NAMES utf8mb4;

ALTER TABLE categories ADD COLUMN translations MEDIUMTEXT NULL;
UPDATE categories SET translations = JSON_OBJECT('en', JSON_OBJECT('name', name, 'description', description));

ALTER TABLE products ADD COLUMN translations MEDIUMTEXT NULL;
UPDATE products SET translations = JSON_OBJECT('en', JSON_OBJECT('name', name, 'description', description, 'fabric', fabric, 'care', care));

ALTER TABLE banners ADD COLUMN translations MEDIUMTEXT NULL;
UPDATE banners SET translations = JSON_OBJECT('en', JSON_OBJECT('title', title, 'subtitle', subtitle, 'button_label', button_label));

ALTER TABLE posts ADD COLUMN translations MEDIUMTEXT NULL;
UPDATE posts SET translations = JSON_OBJECT('en', JSON_OBJECT('title', title, 'excerpt', excerpt, 'body', body));

INSERT IGNORE INTO settings (name, value) SELECT CONCAT(name, '_en'), value FROM settings WHERE name IN ('story_title', 'story_text');
