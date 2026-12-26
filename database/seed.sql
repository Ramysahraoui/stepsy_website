-- Stepsy Pyjama: starter data. Import after schema.sql.
--
-- SAMPLE CONTENT: products, prices, fabrics, stock and the flat delivery fee are
-- placeholders to replace from the dashboard. Illustrations are original artwork.
--
-- The admin (admin@stepsy.local) has no usable password here, because this file is public.
-- bin/setup.php creates one. If you imported this file yourself: php bin/setup.php --password

SET NAMES utf8mb4;

INSERT INTO users (name, email, password_hash, role, must_change_password) VALUES
('Boutique', 'admin@stepsy.local', '!', 'admin', 1);

INSERT INTO settings (name, value) VALUES
('shop_phone', '0782 35 74 97'),
('shop_email', ''),
('shop_address', 'Douéra, Alger'),
('map_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3041.8033889593976!2d2.9420048758325303!3d36.67104247228411!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x128faf004035ffb7%3A0x589f5008957704aa!2sStepsy!5e1!3m2!1sfr!2sdz!4v1798292041806!5m2!1sfr!2sdz'),
('instagram_url', 'https://www.instagram.com/stepsy.pyjama/'),
('facebook_url', 'https://www.facebook.com/p/Stepsy-pyjama-61582861193336/'),
('tiktok_url', 'https://www.tiktok.com/@stepsy.pyjama'),
('free_delivery_from', '0'),
('story_title', 'À propos de Stepsy'),
('story_text', 'Stepsy vend des pyjamas, chemises de nuit, peignoirs et tenues d’intérieur pour femme.

Si vous hésitez entre deux tailles, envoyez-nous vos mesures et nous vous aiderons à choisir.'),
('story_title_ar', 'عن ستيبسي'),
('story_text_ar', 'تبيع ستيبسي البيجامات وقمصان النوم والأرواب والأطقم المنزلية للنساء.

إذا كنت مترددة بين مقاسين، أرسلي لنا قياساتك وسنساعدك على الاختيار.'),
('story_title_en', 'About Stepsy'),
('story_text_en', 'Stepsy sells pyjamas, nightdresses, robes and lounge sets for women.

If you hesitate between two sizes, send us your measurements and we will help you choose.');

INSERT INTO wilayas (code, name, delivery_fee) VALUES
(1, 'Adrar', 600.00),
(2, 'Chlef', 600.00),
(3, 'Laghouat', 600.00),
(4, 'Oum El Bouaghi', 600.00),
(5, 'Batna', 600.00),
(6, 'Béjaïa', 600.00),
(7, 'Biskra', 600.00),
(8, 'Béchar', 600.00),
(9, 'Blida', 600.00),
(10, 'Bouira', 600.00),
(11, 'Tamanrasset', 600.00),
(12, 'Tébessa', 600.00),
(13, 'Tlemcen', 600.00),
(14, 'Tiaret', 600.00),
(15, 'Tizi Ouzou', 600.00),
(16, 'Alger', 600.00),
(17, 'Djelfa', 600.00),
(18, 'Jijel', 600.00),
(19, 'Sétif', 600.00),
(20, 'Saïda', 600.00),
(21, 'Skikda', 600.00),
(22, 'Sidi Bel Abbès', 600.00),
(23, 'Annaba', 600.00),
(24, 'Guelma', 600.00),
(25, 'Constantine', 600.00),
(26, 'Médéa', 600.00),
(27, 'Mostaganem', 600.00),
(28, 'M''Sila', 600.00),
(29, 'Mascara', 600.00),
(30, 'Ouargla', 600.00),
(31, 'Oran', 600.00),
(32, 'El Bayadh', 600.00),
(33, 'Illizi', 600.00),
(34, 'Bordj Bou Arréridj', 600.00),
(35, 'Boumerdès', 600.00),
(36, 'El Tarf', 600.00),
(37, 'Tindouf', 600.00),
(38, 'Tissemsilt', 600.00),
(39, 'El Oued', 600.00),
(40, 'Khenchela', 600.00),
(41, 'Souk Ahras', 600.00),
(42, 'Tipaza', 600.00),
(43, 'Mila', 600.00),
(44, 'Aïn Defla', 600.00),
(45, 'Naâma', 600.00),
(46, 'Aïn Témouchent', 600.00),
(47, 'Ghardaïa', 600.00),
(48, 'Relizane', 600.00),
(49, 'Timimoun', 600.00),
(50, 'Bordj Badji Mokhtar', 600.00),
(51, 'Ouled Djellal', 600.00),
(52, 'Béni Abbès', 600.00),
(53, 'In Salah', 600.00),
(54, 'In Guezzam', 600.00),
(55, 'Touggourt', 600.00),
(56, 'Djanet', 600.00),
(57, 'El M''Ghair', 600.00),
(58, 'El Meniaa', 600.00),
(59, 'Aflou', 600.00),
(60, 'Barika', 600.00),
(61, 'El Kantara', 600.00),
(62, 'Bir El Ater', 600.00),
(63, 'El Aricha', 600.00),
(64, 'Ksar Chellala', 600.00),
(65, 'Aïn Oussera', 600.00),
(66, 'Messaad', 600.00),
(67, 'Ksar El Boukhari', 600.00),
(68, 'Bou Saâda', 600.00),
(69, 'El Abiodh Sidi Cheikh', 600.00);

INSERT INTO categories (id, name, slug, description, image, sort_order, translations) VALUES
(1, 'Pyjamas', 'pyjamas', 'Boutonnés, rayés, à carreaux, longs ou courts', 'assets/products/candy-stripe-rose-1.svg', 1, '{"ar": {"name": "بيجامات", "description": "بأزرار أو خطوط أو مربعات، طويلة أو قصيرة"}, "en": {"name": "Pyjamas", "description": "Button-fronts, stripes and checks, long or short"}}'),
(2, 'Chemises et peignoirs', 'nightdresses-robes', 'À porter seuls ou par-dessus le pyjama', 'assets/products/meadow-nightdress-butter-1.svg', 2, '{"ar": {"name": "قمصان نوم وأرواب", "description": "تُلبس وحدها أو فوق البيجامة"}, "en": {"name": "Nightdresses and robes", "description": "To wear alone or over your pyjama"}}'),
(3, 'Tenues d’intérieur', 'loungewear', 'Tee-shirts, sweats et pantalons souples', 'assets/products/weekend-tee-forest-1.svg', 3, '{"ar": {"name": "ملابس منزلية", "description": "تيشيرتات وهوديات وسراويل مريحة"}, "en": {"name": "Loungewear", "description": "Tees, hoodies and soft trousers"}}'),
(4, 'Hiver', 'winter', 'Flanelle, polaire et coton gratté', 'assets/products/hooded-lounge-oat-1.svg', 4, '{"ar": {"name": "شتاء", "description": "فلانيل وفليس وقطن مبطّن"}, "en": {"name": "Winter", "description": "Flannel, fleece and brushed cotton"}}');

INSERT INTO products (id, name, slug, description, fabric, care, price, compare_at_price, low_stock_threshold, is_published, is_featured, created_at, translations) VALUES
(1, 'Pyjama rayé Candy', 'candy-stripe', 'Le pyjama boutonné classique, coupe ample et passepoil contrasté. Rayures larges, poche poitrine et pantalon droit à taille élastique.', 'Popeline de coton', 'Lavage en machine à 30 °C, séchage à l’ombre', 4900, NULL, 3, 1, 1, NOW() - INTERVAL 5 DAY, '{"ar": {"name": "بيجامة كاندي المخططة", "description": "البيجامة الكلاسيكية بأزرار، بقصة واسعة وحواف بلون مغاير. خطوط عريضة وجيب على الصدر وسروال مستقيم بخصر مطاطي.", "fabric": "بوبلين قطني", "care": "يُغسل في الغسالة على 30 درجة ويُجفف في الظل"}, "en": {"name": "Candy stripe pyjama", "description": "The classic button-front, cut loose and edged with contrast piping. Wide stripes, a chest pocket and straight trousers with an elastic waist.", "fabric": "Cotton poplin", "care": "Machine wash at 30°C, dry in the shade"}}'),
(2, 'Pyjama Clair de lune', 'moonlight', 'De petites lunes et des étoiles sur un ensemble à manches longues. Col tailleur en haut, pantalon ample en bas.', 'Satin de coton', 'Lavage en machine à 30 °C, séchage à l’ombre', 5400, NULL, 3, 1, 1, NOW() - INTERVAL 10 DAY, '{"ar": {"name": "بيجامة ضوء القمر", "description": "أقمار ونجوم صغيرة على طقم بأكمام طويلة. ياقة كلاسيكية في الأعلى وسروال مريح في الأسفل.", "fabric": "ساتان قطني", "care": "يُغسل في الغسالة على 30 درجة ويُجفف في الظل"}, "en": {"name": "Moonlight pyjama", "description": "Small moons and stars scattered over a long-sleeved set. A notched collar on top, relaxed trousers below.", "fabric": "Cotton sateen", "care": "Machine wash at 30°C, dry in the shade"}}'),
(3, 'Chemise de nuit Prairie', 'meadow-nightdress', 'Une chemise de nuit ample et boutonnée qui descend sous le genou, à manches courtes et motif fleuri.', 'Voile de coton', 'Lavage en machine à 30 °C, séchage à l’ombre', 3900, 4500, 3, 1, 1, NOW() - INTERVAL 2 DAY, '{"ar": {"name": "قميص نوم المرج", "description": "قميص نوم واسع بأزرار يصل إلى ما تحت الركبة، بأكمام قصيرة ونقشة زهور.", "fabric": "فوال قطني", "care": "يُغسل في الغسالة على 30 درجة ويُجفف في الظل"}, "en": {"name": "Meadow nightdress", "description": "A loose button-through nightdress that falls below the knee, with short sleeves and a flower print.", "fabric": "Cotton voile", "care": "Machine wash at 30°C, dry in the shade"}}'),
(4, 'Ensemble short vichy', 'gingham-short', 'Un haut à manches courtes et un short à grands carreaux, pour les nuits chaudes.', 'Coton gaufré', 'Lavage en machine à 30 °C, séchage à l’ombre', 4200, NULL, 3, 1, 1, NOW() - INTERVAL 7 DAY, '{"ar": {"name": "طقم شورت بمربعات", "description": "قطعة علوية بأكمام قصيرة وشورت بمربعات كبيرة، لليالي الحارة.", "fabric": "قطن مجعّد (سيرساكر)", "care": "يُغسل في الغسالة على 30 درجة ويُجفف في الظل"}, "en": {"name": "Gingham short set", "description": "A short-sleeved top and shorts in a big check, for warm nights.", "fabric": "Cotton seersucker", "care": "Machine wash at 30°C, dry in the shade"}}'),
(5, 'Peignoir Nuage', 'cloud-robe', 'Un peignoir croisé à col châle, avec deux poches plaquées et une ceinture à nouer. À porter par-dessus le pyjama.', 'Polaire grattée', 'Lavage en machine à 30 °C, séchage à l’ombre', 6800, NULL, 3, 1, 1, NOW() - INTERVAL 12 DAY, '{"ar": {"name": "روب السحابة", "description": "روب ملفوف بياقة شال وجيبين وحزام يُربط. يُلبس فوق البيجامة.", "fabric": "فليس ناعم", "care": "يُغسل في الغسالة على 30 درجة ويُجفف في الظل"}, "en": {"name": "Cloud robe", "description": "A wrap robe with a shawl collar, two patch pockets and a tie belt. Wear it over your pyjama.", "fabric": "Brushed fleece", "care": "Machine wash at 30°C, dry in the shade"}}'),
(6, 'Pyjama à fines rayures', 'pinstripe', 'De fines rayures sur un ensemble ample à manches longues, boutonné devant, avec une poche poitrine.', 'Popeline de coton', 'Lavage en machine à 30 °C, séchage à l’ombre', 5600, NULL, 3, 1, 0, NOW() - INTERVAL 4 DAY, '{"ar": {"name": "بيجامة بخطوط رفيعة", "description": "خطوط رفيعة على طقم واسع بأكمام طويلة، بأزرار من الأمام وجيب على الصدر.", "fabric": "بوبلين قطني", "care": "يُغسل في الغسالة على 30 درجة ويُجفف في الظل"}, "en": {"name": "Pinstripe pyjama", "description": "A fine stripe on a roomy long-sleeved set, with a buttoned front and a chest pocket.", "fabric": "Cotton poplin", "care": "Machine wash at 30°C, dry in the shade"}}'),
(7, 'Ensemble tee-shirt Week-end', 'weekend-tee', 'Un tee-shirt à col rond et un pantalon long. Bords contrastés au col, aux manches et aux ourlets.', 'Jersey de coton', 'Lavage en machine à 30 °C, séchage à l’ombre', 4400, NULL, 3, 1, 0, NOW() - INTERVAL 9 DAY, '{"ar": {"name": "طقم تيشيرت نهاية الأسبوع", "description": "تيشيرت بياقة دائرية وسروال طويل. حواف بلون مغاير عند الياقة والأكمام والأطراف.", "fabric": "جيرسي قطني", "care": "يُغسل في الغسالة على 30 درجة ويُجفف في الظل"}, "en": {"name": "Weekend tee set", "description": "A crew-neck tee with full-length trousers. Contrast trim at the neck, sleeves and hems.", "fabric": "Cotton jersey", "care": "Machine wash at 30°C, dry in the shade"}}'),
(8, 'Ensemble à capuche', 'hooded-lounge', 'Un sweat à capuche avec poche devant et un jogging resserré aux chevilles, en polaire épaisse pour l’hiver.', 'Polaire de coton gratté', 'Lavage en machine à 30 °C, séchage à l’ombre', 7200, 7900, 3, 1, 0, NOW() - INTERVAL 1 DAY, '{"ar": {"name": "طقم بقبعة", "description": "هودي بجيب أمامي وسروال رياضي بأطراف مضمومة، من الفليس السميك للشتاء.", "fabric": "فليس قطني مبطّن", "care": "يُغسل في الغسالة على 30 درجة ويُجفف في الظل"}, "en": {"name": "Hooded lounge set", "description": "A hoodie with a front pocket and cuffed joggers, in thick fleece for winter.", "fabric": "Brushed cotton fleece", "care": "Machine wash at 30°C, dry in the shade"}}'),
(12, 'Pyjama d’hiver à carreaux', 'winter-check', 'Une épaisse flanelle grattée à carreaux pour les semaines les plus froides, avec un col tailleur et un pantalon ample.', 'Flanelle grattée', 'Lavage en machine à 30 °C, séchage à l’ombre', 5900, NULL, 3, 1, 1, NOW() - INTERVAL 8 DAY, '{"ar": {"name": "بيجامة شتوية بمربعات", "description": "قماش سميك ناعم بمربعات لأبرد الأسابيع، بياقة كلاسيكية وسروال مريح.", "fabric": "فلانيل ناعم", "care": "يُغسل في الغسالة على 30 درجة ويُجفف في الظل"}, "en": {"name": "Winter check pyjama", "description": "A thick brushed check for the coldest weeks, with a notched collar and loose trousers.", "fabric": "Brushed flannel", "care": "Machine wash at 30°C, dry in the shade"}}');

INSERT INTO category_product (category_id, product_id) VALUES
(1, 1),
(1, 2),
(2, 3),
(1, 4),
(2, 5),
(4, 5),
(1, 6),
(3, 7),
(3, 8),
(4, 8),
(1, 12),
(4, 12);

INSERT INTO collections (name, slug, tagline, story, image, sort_order, is_active, translations) VALUES
('Clair de lune', 'clair-de-lune', 'Bleu nuit, satin de coton et une lampe laissée allumée.', 'Trois pièces pour la dernière heure du soir. Un ensemble semé de lunes en satin de coton, un pyjama à fines rayures en popeline, et un peignoir à nouer par-dessus.\n\nLes coupes sont amples et couvrantes : manches longues et pantalon large.', 'assets/collections/satin-midnight.webp', 1, 1, '{"ar": {"name": "ضوء القمر", "tagline": "أزرق ليلي وساتان قطني ومصباح تُرك مضاءً.", "story": "ثلاث قطع لآخر ساعة من المساء. طقم من الساتان القطني تزيّنه أقمار صغيرة، وبيجامة من البوبلين بخطوط رفيعة، وروب يُربط فوقهما.\\n\\nالقصّات واسعة وساترة: أكمام طويلة وسروال واسع."}, "en": {"name": "Moonlight", "tagline": "Midnight blue, cotton satin and a lamp left on.", "story": "Three pieces for the last hour of the evening. A cotton satin set scattered with moons, a pinstripe pyjama in poplin, and a robe to tie over them.\\n\\nThe cuts are loose and covering: long sleeves and wide trousers."}}'),
('Nuits froides', 'nuits-froides', 'Flanelle grattée et polaire épaisse pour les chambres froides.', 'Quand il fait froid dans la chambre, l’épaisseur compte plus que l’imprimé. La flanelle est grattée, la polaire est épaisse, et le peignoir croisé a deux poches et une ceinture à nouer.', 'assets/collections/satin-ivory.webp', 2, 1, '{"ar": {"name": "ليالٍ باردة", "tagline": "فلانيل ناعم وفليس سميك للغرف الباردة.", "story": "عندما تبرد الغرفة تصبح سماكة القماش أهم من نقشته. الفلانيل ناعم، والفليس سميك، وللروب الملفوف جيبان وحزام يُربط."}, "en": {"name": "Cold nights", "tagline": "Brushed flannel and thick fleece for cold bedrooms.", "story": "When the bedroom is cold, weight matters more than print. The flannel is brushed, the fleece is thick, and the wrap robe has two pockets and a tie belt."}}');

INSERT INTO collection_product (collection_id, product_id)
SELECT c.id, p.id FROM collections c JOIN products p ON p.slug IN ('moonlight', 'pinstripe', 'cloud-robe') WHERE c.slug = 'clair-de-lune';
INSERT INTO collection_product (collection_id, product_id)
SELECT c.id, p.id FROM collections c JOIN products p ON p.slug IN ('winter-check', 'hooded-lounge', 'cloud-robe') WHERE c.slug = 'nuits-froides';

INSERT INTO product_images (product_id, path, color, sort_order) VALUES
(1, 'assets/products/candy-stripe-rose-1.svg', 'Rose', 0),
(1, 'assets/products/candy-stripe-rose-2.svg', 'Rose', 1),
(1, 'assets/products/candy-stripe-rose-3.svg', 'Rose', 2),
(1, 'assets/products/candy-stripe-sky-1.svg', 'Bleu ciel', 3),
(1, 'assets/products/candy-stripe-sky-2.svg', 'Bleu ciel', 4),
(1, 'assets/products/candy-stripe-sky-3.svg', 'Bleu ciel', 5),
(2, 'assets/products/moonlight-midnight-1.svg', 'Bleu nuit', 0),
(2, 'assets/products/moonlight-midnight-2.svg', 'Bleu nuit', 1),
(2, 'assets/products/moonlight-midnight-3.svg', 'Bleu nuit', 2),
(2, 'assets/products/moonlight-lilac-1.svg', 'Lilas', 3),
(2, 'assets/products/moonlight-lilac-2.svg', 'Lilas', 4),
(2, 'assets/products/moonlight-lilac-3.svg', 'Lilas', 5),
(3, 'assets/products/meadow-nightdress-butter-1.svg', 'Jaune pâle', 0),
(3, 'assets/products/meadow-nightdress-butter-2.svg', 'Jaune pâle', 1),
(3, 'assets/products/meadow-nightdress-butter-3.svg', 'Jaune pâle', 2),
(3, 'assets/products/meadow-nightdress-sage-1.svg', 'Vert sauge', 3),
(3, 'assets/products/meadow-nightdress-sage-2.svg', 'Vert sauge', 4),
(3, 'assets/products/meadow-nightdress-sage-3.svg', 'Vert sauge', 5),
(4, 'assets/products/gingham-short-berry-1.svg', 'Framboise', 0),
(4, 'assets/products/gingham-short-berry-2.svg', 'Framboise', 1),
(4, 'assets/products/gingham-short-berry-3.svg', 'Framboise', 2),
(4, 'assets/products/gingham-short-sky-1.svg', 'Bleu ciel', 3),
(4, 'assets/products/gingham-short-sky-2.svg', 'Bleu ciel', 4),
(4, 'assets/products/gingham-short-sky-3.svg', 'Bleu ciel', 5),
(5, 'assets/products/cloud-robe-rose-1.svg', 'Rose', 0),
(5, 'assets/products/cloud-robe-rose-2.svg', 'Rose', 1),
(5, 'assets/products/cloud-robe-plum-1.svg', 'Prune', 2),
(5, 'assets/products/cloud-robe-plum-2.svg', 'Prune', 3),
(6, 'assets/products/pinstripe-navy-1.svg', 'Bleu marine', 0),
(6, 'assets/products/pinstripe-navy-2.svg', 'Bleu marine', 1),
(6, 'assets/products/pinstripe-navy-3.svg', 'Bleu marine', 2),
(6, 'assets/products/pinstripe-grey-1.svg', 'Gris', 3),
(6, 'assets/products/pinstripe-grey-2.svg', 'Gris', 4),
(6, 'assets/products/pinstripe-grey-3.svg', 'Gris', 5),
(7, 'assets/products/weekend-tee-forest-1.svg', 'Vert sapin', 0),
(7, 'assets/products/weekend-tee-forest-2.svg', 'Vert sapin', 1),
(7, 'assets/products/weekend-tee-navy-1.svg', 'Bleu marine', 2),
(7, 'assets/products/weekend-tee-navy-2.svg', 'Bleu marine', 3),
(8, 'assets/products/hooded-lounge-oat-1.svg', 'Beige', 0),
(8, 'assets/products/hooded-lounge-oat-2.svg', 'Beige', 1),
(8, 'assets/products/hooded-lounge-plum-1.svg', 'Prune', 2),
(8, 'assets/products/hooded-lounge-plum-2.svg', 'Prune', 3),
(12, 'assets/products/winter-check-red-1.svg', 'Rouge', 0),
(12, 'assets/products/winter-check-red-2.svg', 'Rouge', 1),
(12, 'assets/products/winter-check-red-3.svg', 'Rouge', 2),
(12, 'assets/products/winter-check-forest-1.svg', 'Vert sapin', 3),
(12, 'assets/products/winter-check-forest-2.svg', 'Vert sapin', 4),
(12, 'assets/products/winter-check-forest-3.svg', 'Vert sapin', 5);

INSERT INTO product_variants (product_id, size, color, color_hex, stock) VALUES
(1, 'S', 'Rose', '#f7a9ba', 7),
(1, 'M', 'Rose', '#f7a9ba', 11),
(1, 'L', 'Rose', '#f7a9ba', 4),
(1, 'XL', 'Rose', '#f7a9ba', 8),
(1, 'S', 'Bleu ciel', '#9dbfe8', 12),
(1, 'M', 'Bleu ciel', '#9dbfe8', 5),
(1, 'L', 'Bleu ciel', '#9dbfe8', 9),
(1, 'XL', 'Bleu ciel', '#9dbfe8', 13),
(2, 'S', 'Bleu nuit', '#34406e', 10),
(2, 'M', 'Bleu nuit', '#34406e', 14),
(2, 'L', 'Bleu nuit', '#34406e', 7),
(2, 'XL', 'Bleu nuit', '#34406e', 11),
(2, 'S', 'Lilas', '#c5aee2', 4),
(2, 'M', 'Lilas', '#c5aee2', 8),
(2, 'L', 'Lilas', '#c5aee2', 12),
(2, 'XL', 'Lilas', '#c5aee2', 5),
(3, 'S', 'Jaune pâle', '#ffe08a', 13),
(3, 'M', 'Jaune pâle', '#ffe08a', 6),
(3, 'L', 'Jaune pâle', '#ffe08a', 10),
(3, 'XL', 'Jaune pâle', '#ffe08a', 14),
(3, 'S', 'Vert sauge', '#b4cda7', 7),
(3, 'M', 'Vert sauge', '#b4cda7', 11),
(3, 'L', 'Vert sauge', '#b4cda7', 4),
(3, 'XL', 'Vert sauge', '#b4cda7', 0),
(4, 'S', 'Framboise', '#cf4775', 5),
(4, 'M', 'Framboise', '#cf4775', 9),
(4, 'L', 'Framboise', '#cf4775', 13),
(4, 'XL', 'Framboise', '#cf4775', 6),
(4, 'S', 'Bleu ciel', '#5b86c9', 10),
(4, 'M', 'Bleu ciel', '#5b86c9', 14),
(4, 'L', 'Bleu ciel', '#5b86c9', 7),
(4, 'XL', 'Bleu ciel', '#5b86c9', 11),
(5, 'S', 'Rose', '#f7c9d4', 2),
(5, 'M', 'Rose', '#f7c9d4', 12),
(5, 'L', 'Rose', '#f7c9d4', 5),
(5, 'S', 'Prune', '#6d4468', 13),
(5, 'M', 'Prune', '#6d4468', 6),
(5, 'L', 'Prune', '#6d4468', 10),
(6, 'S', 'Bleu marine', '#2f3e66', 11),
(6, 'M', 'Bleu marine', '#2f3e66', 4),
(6, 'L', 'Bleu marine', '#2f3e66', 8),
(6, 'XL', 'Bleu marine', '#2f3e66', 12),
(6, 'S', 'Gris', '#b9bbc4', 5),
(6, 'M', 'Gris', '#b9bbc4', 9),
(6, 'L', 'Gris', '#b9bbc4', 13),
(6, 'XL', 'Gris', '#b9bbc4', 0),
(7, 'S', 'Vert sapin', '#4f7058', 14),
(7, 'M', 'Vert sapin', '#4f7058', 7),
(7, 'L', 'Vert sapin', '#4f7058', 11),
(7, 'XL', 'Vert sapin', '#4f7058', 4),
(7, 'S', 'Bleu marine', '#3a4a78', 8),
(7, 'M', 'Bleu marine', '#3a4a78', 12),
(7, 'L', 'Bleu marine', '#3a4a78', 5),
(7, 'XL', 'Bleu marine', '#3a4a78', 9),
(8, 'S', 'Beige', '#d3bfa6', 6),
(8, 'M', 'Beige', '#d3bfa6', 10),
(8, 'L', 'Beige', '#d3bfa6', 14),
(8, 'XL', 'Beige', '#d3bfa6', 7),
(8, 'S', 'Prune', '#5d3a5a', 11),
(8, 'M', 'Prune', '#5d3a5a', 4),
(8, 'L', 'Prune', '#5d3a5a', 8),
(8, 'XL', 'Prune', '#5d3a5a', 12),
(12, 'S', 'Rouge', '#c23b3b', 7),
(12, 'M', 'Rouge', '#c23b3b', 11),
(12, 'L', 'Rouge', '#c23b3b', 4),
(12, 'XL', 'Rouge', '#c23b3b', 8),
(12, 'S', 'Vert sapin', '#3f7355', 12),
(12, 'M', 'Vert sapin', '#3f7355', 5),
(12, 'L', 'Vert sapin', '#3f7355', 9),
(12, 'XL', 'Vert sapin', '#3f7355', 13);

INSERT INTO banners (title, subtitle, button_label, button_link, sort_order, translations) VALUES
('Du fil à linge au lit', 'Pyjamas pour femme. Commandez en ligne, payez à la réception.', 'Voir les pyjamas', '/shop', 1, '{"ar": {"title": "من حبل الغسيل إلى السرير", "subtitle": "بيجامات نسائية. اطلبي عبر الموقع وادفعي عند الاستلام.", "button_label": "تصفحي البيجامات"}, "en": {"title": "Fresh off the line, ready for bed", "subtitle": "Pyjamas for women. Order online and pay when they arrive.", "button_label": "Shop pyjamas"}}'),
('Carreaux d’hiver', 'Flanelle grattée, rouge ou vert sapin, du S au XL.', 'Voir le pyjama à carreaux', '/product/winter-check', 2, '{"ar": {"title": "مربعات شتوية", "subtitle": "فلانيل ناعم بالأحمر أو الأخضر الداكن، من S إلى XL.", "button_label": "شاهدي البيجامة"}, "en": {"title": "Winter checks", "subtitle": "Brushed flannel in red or forest green, sizes S to XL.", "button_label": "See the winter check"}}');

INSERT INTO posts (type, title, slug, excerpt, body, image, is_published, published_at, translations) VALUES
('article', 'Comment choisir la taille de votre pyjama', 'choose-your-pyjama-size', 'Où prendre les mesures, et que faire entre deux tailles.', 'Un pyjama ne doit pas serrer. Si vous êtes entre deux tailles, prenez la plus grande pour bouger librement.

Mesurez la partie la plus large de la poitrine et des hanches avec un mètre souple, par-dessus un vêtement léger. Comparez avec un pyjama que vous aimez déjà, posé à plat.

Vous hésitez encore ? Envoyez-nous vos mesures depuis la page de contact et nous vous aiderons à choisir.', 'assets/products/candy-stripe-sky-3.svg', 1, NOW() - INTERVAL 2 DAY, '{"ar": {"title": "كيف تختارين مقاس بيجامتك", "excerpt": "أين تأخذين القياسات، وماذا تفعلين إذا كنت بين مقاسين.", "body": "يجب ألا تكون البيجامة ضيقة على الجسم. إذا كنت بين مقاسين، فخذي الأكبر لتتحركي بحرية.\\n\\nقيسي أعرض جزء من الصدر والوركين بشريط قياس مرن فوق ملابس خفيفة. ثم قارني مع بيجامة تعجبك بعد بسطها.\\n\\nما زلت مترددة؟ أرسلي لنا قياساتك من صفحة الاتصال وسنساعدك على الاختيار."}, "en": {"title": "How to choose your pyjama size", "excerpt": "Where to measure, and what to do if you are between two sizes.", "body": "Pyjamas should sit away from the body. If you are between two sizes, take the larger one so you can move freely.\\n\\nMeasure around the fullest part of your chest and hips with a soft tape, over light clothing. Compare with a pyjama you already like by laying it flat.\\n\\nStill unsure? Send us your measurements through the contact page and we will help you choose."}}'),
('article', 'Laver un pyjama en coton imprimé', 'washing-printed-pyjamas', 'Température, séchage et repassage.', 'Lavez les imprimés à l’envers à 30 °C avec des couleurs proches. Évitez l’adoucissant sur les tissus grattés : il aplatit les fibres qui tiennent chaud.

Faites sécher à l’ombre, car le soleil fort décolore les tissus.

Repassez le coton encore légèrement humide, en contournant le passepoil plutôt qu’en passant dessus.', 'assets/products/moonlight-lilac-3.svg', 1, NOW() - INTERVAL 9 DAY, '{"ar": {"title": "غسل البيجامات القطنية المطبوعة", "excerpt": "الحرارة والتجفيف والكي.", "body": "اغسلي الأقمشة المطبوعة مقلوبة على 30 درجة مع ألوان متقاربة. تجنبي المنعّم مع الأقمشة المبطّنة لأنه يسطّح الوبر الذي يحفظ الدفء.\\n\\nجففيها في الظل، لأن الشمس القوية تبهت الألوان.\\n\\nاكوي القطن وهو رطب قليلًا، ومرّري المكواة حول الحواف البارزة لا فوقها."}, "en": {"title": "Washing printed cotton pyjamas", "excerpt": "Temperature, drying and ironing.", "body": "Wash prints inside out at 30°C with similar colours. Skip the softener on brushed fabrics, as it flattens the pile that keeps you warm.\\n\\nDry in the shade, because strong sun fades colours.\\n\\nIron cotton while it is slightly damp, and go around the piping rather than over it."}}');
