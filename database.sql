-- AAND PERFUMES database (MySQL / MariaDB - XAMPP)
-- Import this file in phpMyAdmin (Import tab) or run: mysql -u root < database.sql
CREATE DATABASE IF NOT EXISTS aand_perfumes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aand_perfumes;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS password_resets, contact_messages, newsletter, settings, pages, banners, reviews, wishlists,
  order_status_history, order_items, orders, coupons, addresses, inventory_logs, product_variants, products, categories, users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  phone VARCHAR(30) NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('customer','admin','store_manager') NOT NULL DEFAULT 'customer',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE,
  description VARCHAR(255) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NULL,
  name VARCHAR(160) NOT NULL,
  slug VARCHAR(180) NOT NULL UNIQUE,
  gender ENUM('men','women','unisex') NOT NULL DEFAULT 'unisex',
  short_desc VARCHAR(255) NULL,
  description TEXT NULL,
  notes_top VARCHAR(160) NULL,
  notes_heart VARCHAR(160) NULL,
  notes_base VARCHAR(160) NULL,
  image VARCHAR(255) NULL,
  color VARCHAR(9) NOT NULL DEFAULT '#b08d57',
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  is_new TINYINT(1) NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE product_variants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  size_label VARCHAR(40) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  sale_price DECIMAL(10,2) NULL,
  stock INT NOT NULL DEFAULT 0,
  low_stock_threshold INT NOT NULL DEFAULT 5,
  sku VARCHAR(60) NOT NULL UNIQUE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE inventory_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  variant_id INT NOT NULL,
  change_qty INT NOT NULL,
  balance_after INT NOT NULL,
  reason VARCHAR(160) NOT NULL,
  ref VARCHAR(60) NULL,
  admin_id INT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX (variant_id),
  FOREIGN KEY (variant_id) REFERENCES product_variants(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE addresses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  label VARCHAR(40) NOT NULL DEFAULT 'Home',
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  address VARCHAR(255) NOT NULL,
  city VARCHAR(80) NOT NULL,
  province VARCHAR(80) NULL,
  postal_code VARCHAR(20) NULL,
  is_default TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE coupons (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(40) NOT NULL UNIQUE,
  type ENUM('percent','fixed') NOT NULL DEFAULT 'percent',
  value DECIMAL(10,2) NOT NULL,
  min_order DECIMAL(10,2) NOT NULL DEFAULT 0,
  max_uses INT NOT NULL DEFAULT 0,
  used_count INT NOT NULL DEFAULT 0,
  expires_at DATE NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_no VARCHAR(30) NOT NULL UNIQUE,
  user_id INT NULL,
  store_id INT NULL,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  address VARCHAR(255) NOT NULL,
  city VARCHAR(80) NOT NULL,
  province VARCHAR(80) NULL,
  postal_code VARCHAR(20) NULL,
  payment_method ENUM('cod','bank') NOT NULL DEFAULT 'cod',
  payment_status ENUM('unpaid','paid','refunded') NOT NULL DEFAULT 'unpaid',
  status ENUM('pending','confirmed','processing','shipped','out_for_delivery','delivered','cancelled','returned') NOT NULL DEFAULT 'pending',
  subtotal DECIMAL(10,2) NOT NULL,
  discount DECIMAL(10,2) NOT NULL DEFAULT 0,
  shipping DECIMAL(10,2) NOT NULL DEFAULT 0,
  total DECIMAL(10,2) NOT NULL,
  coupon_code VARCHAR(40) NULL,
  notes VARCHAR(500) NULL,
  courier VARCHAR(80) NULL,
  tracking_no VARCHAR(80) NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX (user_id), INDEX (status), INDEX (created_at),
  INDEX (store_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (store_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  variant_id INT NULL,
  name VARCHAR(160) NOT NULL,
  size_label VARCHAR(40) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  qty INT NOT NULL,
  line_total DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE order_status_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  status VARCHAR(30) NOT NULL,
  note VARCHAR(255) NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE wishlists (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  UNIQUE KEY uq_wish (user_id, product_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  user_id INT NOT NULL,
  rating TINYINT NOT NULL,
  comment VARCHAR(1000) NULL,
  is_approved TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE banners (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160) NOT NULL,
  subtitle VARCHAR(255) NULL,
  button_text VARCHAR(40) NULL,
  link VARCHAR(255) NULL,
  image VARCHAR(255) NULL,
  bg_color VARCHAR(9) NOT NULL DEFAULT '#1f2d27',
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE pages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(80) NOT NULL UNIQUE,
  title VARCHAR(160) NOT NULL,
  content MEDIUMTEXT NULL
) ENGINE=InnoDB;

CREATE TABLE settings (k VARCHAR(60) PRIMARY KEY, v TEXT NULL) ENGINE=InnoDB;

CREATE TABLE newsletter (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(160) NOT NULL UNIQUE,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  phone VARCHAR(30) NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(160) NOT NULL,
  token_hash CHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  INDEX (email)
) ENGINE=InnoDB;


-- ------------------------ SEED DATA ------------------------

INSERT INTO users (name,email,phone,password_hash,role) VALUES
('Store Admin','admin@aandperfumes.test','03000000000','$2y$10$kp5k7huqEZr0qbc.oTvG8eV0X8wrhr8EKuhxE72wgX9wucnrtMKU.','admin'),
('Demo Customer','customer@aandperfumes.test','03001234567','$2y$10$VaCeiD1Lb3pxXICf106JTeNVjkbYDMXqw5zBm/2NFb6B1WBWQ7QIa','customer');

INSERT INTO categories (name,slug,description,sort_order) VALUES
('Men','men','Bold, woody and fresh fragrances',1),
('Women','women','Floral, fruity and warm gourmand scents',2),
('Unisex','unisex','Fragrances made for everyone',3),
('Oud & Attar','oud-attar','Rich, long-lasting oriental blends',4),
('Gift Sets','gift-sets','Beautifully boxed sets for gifting',5);

INSERT INTO products (category_id,name,slug,gender,short_desc,description,notes_top,notes_heart,notes_base,color,is_featured,is_new) VALUES
((SELECT id FROM categories WHERE slug='oud-attar'),'Noir Oud','noir-oud','unisex','A deep, smoky oud softened by rose and warm amber.','A deep, smoky oud softened by rose and warm amber. Long-lasting eau de parfum concentration.','Saffron, Bergamot','Oud, Rose','Amber, Musk','#3a2a1c',1,0),
((SELECT id FROM categories WHERE slug='unisex'),'Amber Dusk','amber-dusk','unisex','Golden hour in a bottle: spiced citrus melting into resinous amber.','Golden hour in a bottle: spiced citrus melting into resinous amber. Long-lasting eau de parfum concentration.','Orange Peel, Cardamom','Amber, Labdanum','Vanilla, Tonka','#b8692f',1,1),
((SELECT id FROM categories WHERE slug='women'),'Velvet Rose','velvet-rose','women','A plush, romantic rose with a clean musky finish.','A plush, romantic rose with a clean musky finish. Long-lasting eau de parfum concentration.','Pink Pepper, Lychee','Damask Rose, Peony','Patchouli, White Musk','#a63d52',1,0),
((SELECT id FROM categories WHERE slug='men'),'Citrus Lagoon','citrus-lagoon','men','Bright, salty and crisp. Made for hot days and open windows.','Bright, salty and crisp. Made for hot days and open windows. Long-lasting eau de parfum concentration.','Lemon, Grapefruit, Mint','Sea Salt, Neroli','Cedar, Ambergris','#2e8fa0',1,1),
((SELECT id FROM categories WHERE slug='men'),'Midnight Musk','midnight-musk','men','Dark, smooth and magnetic with a leathery heart.','Dark, smooth and magnetic with a leathery heart. Long-lasting eau de parfum concentration.','Black Pepper, Cardamom','Leather, Iris','Dark Musk, Cedar','#1d2433',0,0),
((SELECT id FROM categories WHERE slug='oud-attar'),'Saffron Gold','saffron-gold','unisex','Luxurious saffron wrapped in sandalwood and warm amber.','Luxurious saffron wrapped in sandalwood and warm amber. Long-lasting eau de parfum concentration.','Saffron, Cinnamon','Gold Amber, Jasmine','Oud, Sandalwood','#c9a24a',1,0),
((SELECT id FROM categories WHERE slug='women'),'White Iris','white-iris','women','Powdery, elegant and quietly confident.','Powdery, elegant and quietly confident. Long-lasting eau de parfum concentration.','Aldehydes, Pear','Iris, Lily of the Valley','Cashmere Woods, Vanilla','#c9c4d6',0,1),
((SELECT id FROM categories WHERE slug='unisex'),'Desert Sandal','desert-sandal','unisex','Creamy sandalwood warmed by dry desert spice.','Creamy sandalwood warmed by dry desert spice. Long-lasting eau de parfum concentration.','Cumin, Cardamom','Sandalwood, Myrrh','Vetiver, Leather','#a07b4f',0,0),
((SELECT id FROM categories WHERE slug='men'),'Cedar & Smoke','cedar-smoke','men','Campfire woods and cool juniper for a rugged, calm profile.','Campfire woods and cool juniper for a rugged, calm profile. Long-lasting eau de parfum concentration.','Juniper, Smoked Tea','Cedar, Birch','Oakmoss, Guaiac','#4b4036',0,0),
((SELECT id FROM categories WHERE slug='women'),'Jasmine Bloom','jasmine-bloom','women','Sun-warmed jasmine with a fresh green sparkle.','Sun-warmed jasmine with a fresh green sparkle. Long-lasting eau de parfum concentration.','Mandarin, Green Tea','Jasmine Sambac, Tuberose','Sandalwood, Musk','#d9a7b8',0,1),
((SELECT id FROM categories WHERE slug='men'),'Royal Vetiver','royal-vetiver','men','A refined, earthy vetiver with an aromatic lift.','A refined, earthy vetiver with an aromatic lift. Long-lasting eau de parfum concentration.','Grapefruit, Lavender','Vetiver, Geranium','Tonka, Amber','#3f5a3a',0,0),
((SELECT id FROM categories WHERE slug='women'),'Vanilla Ember','vanilla-ember','women','Warm vanilla with a glowing, slightly smoky edge.','Warm vanilla with a glowing, slightly smoky edge. Long-lasting eau de parfum concentration.','Pear, Cinnamon','Vanilla Bean, Caramel','Benzoin, Sandalwood','#8c4a2b',1,0),
((SELECT id FROM categories WHERE slug='gift-sets'),'Discovery Set','discovery-set','unisex','Try six of our best-sellers in travel sprays, beautifully boxed.','Try six of our best-sellers in travel sprays, beautifully boxed. Long-lasting eau de parfum concentration.','Six 10ml travel sprays','Best-sellers collection','Gift boxed','#b08d57',0,1);

INSERT INTO product_variants (product_id,size_label,price,sale_price,stock,low_stock_threshold,sku) VALUES
((SELECT id FROM products WHERE slug='noir-oud'),'50ml',5200,NULL,30,5,'NO01-50'),
((SELECT id FROM products WHERE slug='noir-oud'),'100ml',8900,NULL,18,5,'NO01-100'),
((SELECT id FROM products WHERE slug='amber-dusk'),'50ml',4200,NULL,31,5,'AD02-50'),
((SELECT id FROM products WHERE slug='amber-dusk'),'100ml',7400,NULL,19,5,'AD02-100'),
((SELECT id FROM products WHERE slug='velvet-rose'),'50ml',3900,NULL,32,5,'VR03-50'),
((SELECT id FROM products WHERE slug='velvet-rose'),'100ml',6900,5865,20,5,'VR03-100'),
((SELECT id FROM products WHERE slug='citrus-lagoon'),'50ml',3200,NULL,33,5,'CL04-50'),
((SELECT id FROM products WHERE slug='citrus-lagoon'),'100ml',5600,NULL,21,5,'CL04-100'),
((SELECT id FROM products WHERE slug='midnight-musk'),'50ml',3600,NULL,5,5,'MM05-50'),
((SELECT id FROM products WHERE slug='midnight-musk'),'100ml',6300,NULL,22,5,'MM05-100'),
((SELECT id FROM products WHERE slug='saffron-gold'),'50ml',4800,NULL,35,5,'SG06-50'),
((SELECT id FROM products WHERE slug='saffron-gold'),'100ml',8400,NULL,23,5,'SG06-100'),
((SELECT id FROM products WHERE slug='white-iris'),'50ml',3500,NULL,36,5,'WI07-50'),
((SELECT id FROM products WHERE slug='white-iris'),'100ml',6200,NULL,24,5,'WI07-100'),
((SELECT id FROM products WHERE slug='desert-sandal'),'50ml',3800,NULL,37,5,'DS08-50'),
((SELECT id FROM products WHERE slug='desert-sandal'),'100ml',6600,5610,25,5,'DS08-100'),
((SELECT id FROM products WHERE slug='cedar-smoke'),'50ml',3400,NULL,38,5,'CS09-50'),
((SELECT id FROM products WHERE slug='cedar-smoke'),'100ml',5900,NULL,26,5,'CS09-100'),
((SELECT id FROM products WHERE slug='jasmine-bloom'),'50ml',3300,NULL,39,5,'JB10-50'),
((SELECT id FROM products WHERE slug='jasmine-bloom'),'100ml',5800,NULL,3,5,'JB10-100'),
((SELECT id FROM products WHERE slug='royal-vetiver'),'50ml',3700,NULL,40,5,'RV11-50'),
((SELECT id FROM products WHERE slug='royal-vetiver'),'100ml',6500,NULL,28,5,'RV11-100'),
((SELECT id FROM products WHERE slug='vanilla-ember'),'50ml',3600,NULL,41,5,'VE12-50'),
((SELECT id FROM products WHERE slug='vanilla-ember'),'100ml',6400,NULL,29,5,'VE12-100'),
((SELECT id FROM products WHERE slug='discovery-set'),'6 x 10ml',4500,NULL,25,5,'DS13-SET');

INSERT INTO inventory_logs (variant_id,change_qty,balance_after,reason,ref)
SELECT id, stock, stock, 'Opening stock', 'SEED' FROM product_variants;

INSERT INTO coupons (code,type,value,min_order,max_uses,expires_at) VALUES
('WELCOME10','percent',10,2000,0,NULL),
('FLAT500','fixed',500,6000,100,'2027-12-31');

INSERT INTO banners (title,subtitle,button_text,link,bg_color,sort_order) VALUES
('Scent that stays with you','Discover our new Amber Dusk and Citrus Lagoon, made to last all day.','Shop New Arrivals','shop.php?sort=new','#1f2d27',1),
('Oud, reimagined','Deep, smoky and refined. Explore the Oud & Attar collection.','Explore Oud','shop.php?cat=oud-attar','#3a2a1c',2),
('Gift the unforgettable','Beautifully boxed sets with free shipping over Rs. 5,000.','Shop Gift Sets','shop.php?cat=gift-sets','#5a2536',3);

INSERT INTO pages (slug,title,content) VALUES
('about-us','About Us','<p>AAND PERFUMES creates long-lasting fragrances for everyday wear and special moments. Each scent is blended with quality ingredients and made to be enjoyed by everyone.</p><p>Edit this page from <strong>Admin &rarr; Pages</strong>.</p>'),
('contact-us','Contact Us','<p>Questions about an order or a fragrance? Send us a message and we will reply within one working day.</p>'),
('faqs','Frequently Asked Questions','<h3>How long does delivery take?</h3><p>Orders are delivered within 3-5 working days across Pakistan.</p><h3>Are your perfumes authentic?</h3><p>Yes. Every bottle is made and quality-checked by us.</p><h3>Can I pay on delivery?</h3><p>Yes, Cash on Delivery is available nationwide.</p><h3>How can I track my order?</h3><p>Use the Track Order page with your order number and email, or log in to your account.</p>'),
('shipping-policy','Shipping Policy','<p>We ship across Pakistan. Orders are processed within 24 hours (working days) and usually arrive in 3-5 working days.</p><p>Shipping is a flat fee, and free above the minimum order value shown at checkout.</p>'),
('return-policy','Return &amp; Exchange Policy','<p>If your item arrives damaged or incorrect, contact us within 3 days of delivery with photos and we will replace it. Opened or used products cannot be returned for hygiene reasons.</p>'),
('privacy-policy','Privacy Policy','<p>We collect only the information needed to process your orders and improve your experience. We never sell your personal data.</p>'),
('terms-and-conditions','Terms &amp; Conditions','<p>By placing an order you agree to provide accurate information and to our shipping and return policies. Prices and availability may change without notice.</p>');

INSERT INTO settings (k,v) VALUES
('site_tagline','Long-lasting fragrances, delivered across Pakistan'),
('announcement','Free shipping on orders over Rs. 5,000  |  Cash on Delivery available'),
('contact_email','hello@aandperfumes.test'),
('contact_phone','+92 300 0000000'),
('whatsapp','923000000000'),
('address','Lahore, Pakistan'),
('shipping_fee','250'),
('free_shipping_min','5000'),
('bank_details','Bank: Your Bank Name
Account title: AAND PERFUMES
Account no: 0000-0000000000
IBAN: PK00XXXX0000000000000000
After payment, send the receipt on WhatsApp with your order number.'),
('instagram','#'),
('facebook','#');
