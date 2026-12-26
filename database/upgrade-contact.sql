-- The shop's phone, networks, address and map, for the bottom of every page.
-- Import it once in phpMyAdmin. It only fills what is still empty: nothing you wrote in the settings is replaced.

SET NAMES utf8mb4;

INSERT INTO settings (name, value) VALUES
('shop_phone', '0782 35 74 97'),
('shop_address', 'Douéra, Alger'),
('instagram_url', 'https://www.instagram.com/stepsy.pyjama/'),
('facebook_url', 'https://www.facebook.com/p/Stepsy-pyjama-61582861193336/'),
('tiktok_url', 'https://www.tiktok.com/@stepsy.pyjama'),
('map_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3041.8033889593976!2d2.9420048758325303!3d36.67104247228411!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x128faf004035ffb7%3A0x589f5008957704aa!2sStepsy!5e1!3m2!1sfr!2sdz!4v1798292041806!5m2!1sfr!2sdz')
ON DUPLICATE KEY UPDATE value = IF(value = '', VALUES(value), value);
