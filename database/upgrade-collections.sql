-- Only for a shop installed before collections. Import it once in phpMyAdmin; importing it again does no harm.
-- It adds two tables and two example collections, HIDDEN: open Collections in the dashboard to change, show or delete them.
-- Nothing existing is changed or removed.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS collections (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    slug VARCHAR(170) NOT NULL UNIQUE,
    tagline VARCHAR(160) NOT NULL DEFAULT '',
    story TEXT NOT NULL,
    image VARCHAR(255) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    is_private TINYINT(1) NOT NULL DEFAULT 0,
    translations MEDIUMTEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS collection_product (
    collection_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (collection_id, product_id),
    INDEX idx_colp_product (product_id),
    CONSTRAINT fk_colp_collection FOREIGN KEY (collection_id) REFERENCES collections (id) ON DELETE CASCADE,
    CONSTRAINT fk_colp_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO collections (name, slug, tagline, story, image, sort_order, is_active, translations) VALUES
('Clair de lune', 'clair-de-lune', 'Bleu nuit, satin de coton et une lampe laissée allumée.', 'Trois pièces pour la dernière heure du soir. Un ensemble semé de lunes en satin de coton, un pyjama à fines rayures en popeline, et un peignoir à nouer par-dessus.\n\nLes coupes sont amples et couvrantes : manches longues et pantalon large.', 'assets/collections/satin-midnight.webp', 1, 0, '{"ar": {"name": "ضوء القمر", "tagline": "أزرق ليلي وساتان قطني ومصباح تُرك مضاءً.", "story": "ثلاث قطع لآخر ساعة من المساء. طقم من الساتان القطني تزيّنه أقمار صغيرة، وبيجامة من البوبلين بخطوط رفيعة، وروب يُربط فوقهما.\\n\\nالقصّات واسعة وساترة: أكمام طويلة وسروال واسع."}, "en": {"name": "Moonlight", "tagline": "Midnight blue, cotton satin and a lamp left on.", "story": "Three pieces for the last hour of the evening. A cotton satin set scattered with moons, a pinstripe pyjama in poplin, and a robe to tie over them.\\n\\nThe cuts are loose and covering: long sleeves and wide trousers."}}'),
('Nuits froides', 'nuits-froides', 'Flanelle grattée et polaire épaisse pour les chambres froides.', 'Quand il fait froid dans la chambre, l’épaisseur compte plus que l’imprimé. La flanelle est grattée, la polaire est épaisse, et le peignoir croisé a deux poches et une ceinture à nouer.', 'assets/collections/satin-ivory.webp', 2, 0, '{"ar": {"name": "ليالٍ باردة", "tagline": "فلانيل ناعم وفليس سميك للغرف الباردة.", "story": "عندما تبرد الغرفة تصبح سماكة القماش أهم من نقشته. الفلانيل ناعم، والفليس سميك، وللروب الملفوف جيبان وحزام يُربط."}, "en": {"name": "Cold nights", "tagline": "Brushed flannel and thick fleece for cold bedrooms.", "story": "When the bedroom is cold, weight matters more than print. The flannel is brushed, the fleece is thick, and the wrap robe has two pockets and a tie belt."}}');

INSERT IGNORE INTO collection_product (collection_id, product_id)
SELECT c.id, p.id FROM collections c JOIN products p ON p.slug IN ('moonlight', 'pinstripe', 'cloud-robe') WHERE c.slug = 'clair-de-lune';
INSERT IGNORE INTO collection_product (collection_id, product_id)
SELECT c.id, p.id FROM collections c JOIN products p ON p.slug IN ('winter-check', 'hooded-lounge', 'cloud-robe') WHERE c.slug = 'nuits-froides';
