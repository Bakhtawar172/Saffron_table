-- ============================================================================
-- SAFFRON TABLE - demo content for the website (fictional restaurant)
--
-- WHAT THIS DOES
--   Replaces the website CONTENT (settings, menu, locations, slides, banners,
--   FAQs, sweets shop) with the Saffron Table demo data.
--   It does NOT touch users, orders, reservations, messages or admins.
--
-- BEFORE YOU RUN IT
--   1. Back up your database (phpMyAdmin > Export).
--   2. This file assumes the base tables of the project already exist
--      (items, categories, locations, settings, reviews ...). The original project
--      never shipped a full schema, so keep using the database you already have.
--   3. Import it in phpMyAdmin: select your database > Import > choose this file.
--
-- NOTE: it also deletes old reviews (they point at the old menu items).
-- ============================================================================
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS slides(id INT AUTO_INCREMENT PRIMARY KEY,image VARCHAR(255) NULL,title VARCHAR(200) NULL,subtitle VARCHAR(300) NULL,button_text VARCHAR(80) NULL,button_url VARCHAR(255) NULL,sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1);
CREATE TABLE IF NOT EXISTS blocks(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(200) NULL,body MEDIUMTEXT NULL,page VARCHAR(30) NOT NULL DEFAULT 'home',position VARCHAR(30) NOT NULL DEFAULT 'after_story',align VARCHAR(10) NOT NULL DEFAULT 'left',style VARCHAR(10) NOT NULL DEFAULT 'plain',sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1);
CREATE TABLE IF NOT EXISTS faqs(id INT AUTO_INCREMENT PRIMARY KEY,question VARCHAR(300) NOT NULL,answer MEDIUMTEXT NULL,sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1);
CREATE TABLE IF NOT EXISTS banners(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(200) NULL,button_text VARCHAR(80) NULL,link VARCHAR(255) NULL,image VARCHAR(255) NULL,sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1);
CREATE TABLE IF NOT EXISTS sweet_categories(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,sort INT DEFAULT 0,image VARCHAR(100) NULL,in_tabs TINYINT NOT NULL DEFAULT 1);
CREATE TABLE IF NOT EXISTS sweet_items(id INT AUTO_INCREMENT PRIMARY KEY,category_id INT NOT NULL,name VARCHAR(150) NOT NULL,price DECIMAL(10,2) DEFAULT 0,image VARCHAR(100) NULL,active TINYINT NOT NULL DEFAULT 1);

-- website settings
DELETE FROM settings;
INSERT INTO settings (k, v) VALUES
  ('site_name','Saffron Table'),
  ('hero_title','FLAVOUR, SERVED FRESH'),
  ('phone','+92 300 0000000'),
  ('email','hello@saffrontable.example'),
  ('address','12 Saffron Lane, Demo District, Lahore'),
  ('instagram','#'),
  ('facebook','#'),
  ('announce_on','1'),
  ('announce_text','Welcome to the Saffron Table demo: a fictional restaurant built to showcase an ordering platform.'),
  ('announce_link','menu'),
  ('story',''),
  ('hero_image','hero.jpg'),
  ('site_logo','');

-- menu
DELETE FROM reviews;
DELETE FROM items;
DELETE FROM categories;
INSERT INTO categories (id, name, sort) VALUES
  (1,'Pakistani Mains',1),
  (2,'BBQ & Grill',2),
  (3,'Rice & Biryani',3),
  (4,'Chinese',4),
  (5,'Continental',5),
  (6,'Soups & Starters',6);
INSERT INTO items (name, category_id, price, description, image, trending, active) VALUES
  ('Chicken Karahi',1,1650,'Wok-cooked chicken in a rich tomato and green chilli masala, finished with ginger and fresh coriander.','karahi.jpg',1,1),
  ('Mutton Handi',1,2150,'Slow-cooked mutton in a creamy, lightly spiced gravy, served in the pot.','handi.jpg',0,1),
  ('Butter Chicken Masala',1,1550,'Tender chicken in a silky tomato and butter sauce with a touch of cream.','chicken.jpg',0,1),
  ('Daal Fry',1,690,'Yellow lentils tempered with garlic, cumin and dried red chilli.','desi.jpg',0,1),
  ('Saffron Beef Nihari',1,1850,'Overnight-simmered beef shank in a deep, aromatic gravy with ginger and lemon.','mutton.jpg',0,1),
  ('Palak Paneer',1,990,'Fresh cottage cheese cubes in a smooth spinach and garlic sauce.','desi.jpg',0,1),
  ('Seekh Kebab Platter',2,1450,'Four hand-pressed beef seekh kebabs with mint chutney, onion rings and lemon.','kebab.jpg',1,1),
  ('Chicken Tikka (4 pcs)',2,1190,'Yoghurt and spice marinated chicken pieces, grilled over charcoal.','kebab.jpg',0,1),
  ('Malai Boti',2,1290,'Creamy marinated chicken boti, soft and mildly spiced.','chicken.jpg',0,1),
  ('Mixed Grill Platter',2,2890,'Seekh kebab, tikka, malai boti and chops for sharing.','kebab.jpg',0,1),
  ('Chicken Biryani',3,990,'Long-grain basmati layered with spiced chicken, saffron and fried onions.','arabia.jpg',1,1),
  ('Mutton Pulao',3,1390,'Fragrant stock-cooked rice with tender mutton and whole spices.','hero.jpg',0,1),
  ('Vegetable Biryani',3,790,'Seasonal vegetables and saffron rice cooked on dum.','arabia.jpg',0,1),
  ('Egg Fried Rice',3,690,'Wok-tossed rice with egg, spring onion and soy.','hero.jpg',0,1),
  ('Chicken Manchurian',4,1190,'Crispy chicken in a sweet, tangy and spicy garlic sauce.','chicken.jpg',0,1),
  ('Chicken Chowmein',4,890,'Stir-fried noodles with chicken and crunchy vegetables.','pasta.jpg',0,1),
  ('Sweet and Sour Fish',4,1490,'Golden fish pieces with peppers and pineapple in a bright sauce.','fish.jpg',0,1),
  ('Creamy Alfredo Pasta',5,1290,'Penne in a garlic parmesan cream sauce with grilled chicken.','pasta.jpg',1,1),
  ('Grilled Fish with Lemon Butter',5,1790,'Pan-seared fish fillet with lemon butter, greens and baby potatoes.','fish.jpg',0,1),
  ('Chicken Steak',5,1650,'Herb-marinated chicken breast with mushroom sauce and mash.','chicken.jpg',0,1),
  ('Tomato Basil Soup',6,490,'Slow-roasted tomatoes blended with basil and a swirl of cream.','soup.jpg',0,1),
  ('Hot and Sour Soup',6,520,'Peppery, tangy soup with chicken and vegetables.','soup.jpg',0,1),
  ('Crispy Chicken Wings',6,790,'Six wings tossed in a smoky chilli glaze.','chicken.jpg',0,1),
  ('Fresh Garden Salad',6,450,'Crisp seasonal vegetables with lemon and olive oil dressing.','soup.jpg',0,1);

-- locations
DELETE FROM locations;
INSERT INTO locations (name, address, phone, map_url, image) VALUES
  ('Saffron Table - Demo Garden','12 Saffron Lane, Demo District, Lahore','+92 300 0000001','','loc-1.jpg'),
  ('Saffron Table - Old Town','48 Spice Market Road, Old Town, Lahore','+92 300 0000002','','loc-2.jpg'),
  ('Saffron Table - Lakeside','7 Lakeview Avenue, Demo Heights, Lahore','+92 300 0000003','','loc-3.jpg');

-- homepage content
DELETE FROM slides;
DELETE FROM banners;
DELETE FROM faqs;
DELETE FROM blocks;
INSERT INTO slides (image, title, subtitle, button_text, button_url, sort, active) VALUES
  ('assets/img/slide-1.jpg','FLAVOUR, SERVED FRESH','Pakistani · Chinese · Continental','ORDER NOW','menu',1,1),
  ('assets/img/slide-2.jpg','AUTHENTIC DESI FLAVOUR','Cooked fresh to order by our kitchen team','EXPLORE MENU','menu',2,1),
  ('assets/img/slide-3.jpg','BOOK YOUR TABLE','Family dining at three demo branches in Lahore','RESERVE NOW','reserve',3,1);
INSERT INTO banners (title, button_text, link, image, sort, active) VALUES
  ('Saffron Sweets','EXPLORE SWEET SHOP','sweets','assets/img/banner-sweets.jpg',1,1),
  ('Saffron Table - Catering','TAP FOR QUERIES','contact?type=catering','assets/img/banner-catering.jpg',2,1);
INSERT INTO faqs (question, answer, sort, active) VALUES
  ('What kind of food does Saffron Table serve?','We are a <strong>multi-cuisine family restaurant</strong> serving Pakistani, Chinese and Continental food, cooked fresh to order. Browse the full <a href="/menu">menu</a>.',1,1),
  ('Where are the Saffron Table branches?','This demo site has three sample branches in Lahore. See the <a href="/locations">locations</a> page for addresses and directions.',2,1),
  ('Does Saffron Table take reservations?','Yes. You can reserve a table online at any time from the <a href="/reserve">reservations</a> page.',3,1),
  ('Can I order Saffron Table food online?','Yes. Order from the <a href="/menu">online menu</a> for delivery or pickup.',4,1),
  ('Does Saffron Table offer catering?','Yes. Send your event query through the <a href="/contact?type=catering">contact</a> page and the team will get back to you.',5,1),
  ('Is this a real restaurant?','No. Saffron Table is a fictional demo restaurant created to showcase a full restaurant ordering platform.',6,1);

-- sweets shop
DELETE FROM sweet_items;
DELETE FROM sweet_categories;
INSERT INTO sweet_categories (id, name, sort, image, in_tabs) VALUES
  (1,'Mithai',1,'sw-laddoo.jpg',1),
  (2,'Cakes',2,'sw-cake-pink.jpg',1),
  (3,'Bakery',3,'sw-bread.jpg',1),
  (4,'Cookies',4,'sw-cookies.jpg',1),
  (5,'Nimko & Snacks',5,'sw-nimko.jpg',1);
INSERT INTO sweet_items (category_id, name, price, image, active) VALUES
  (1,'Motichoor Laddoo',1800,'sw-motichoor.jpg',1),
  (1,'Besan Laddoo',1600,'sw-laddoo.jpg',1),
  (1,'Pistachio Laddoo',2200,'sw-ladoo-green.jpg',1),
  (1,'Fresh Jalebi',900,'sw-jalebi.jpg',1),
  (1,'Gulab Jamun',1400,'sw-gulab.jpg',1),
  (1,'Assorted Barfi',2000,'sw-barfi.jpg',1),
  (2,'Pink Celebration Cake',3500,'sw-cake-pink.jpg',1),
  (2,'Chocolate Fudge Cake',3800,'sw-cake-choc.jpg',1),
  (2,'Vanilla Cream Cake',3200,'sw-cake-vanilla.jpg',1),
  (3,'Fresh Bread Loaf',250,'sw-bread.jpg',1),
  (4,'Chocolate Chip Cookies',600,'sw-cookies.jpg',1),
  (5,'Crunchy Nimko Mix',700,'sw-nimko.jpg',1);
