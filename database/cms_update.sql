-- OPTIONAL. The website creates these tables by itself the first time it is opened.
-- Run this file in phpMyAdmin (database: saffron_table) only if you prefer to do it by hand.
CREATE TABLE IF NOT EXISTS slides(id INT AUTO_INCREMENT PRIMARY KEY,image VARCHAR(255) NULL,title VARCHAR(200) NULL,subtitle VARCHAR(300) NULL,button_text VARCHAR(80) NULL,button_url VARCHAR(255) NULL,sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1);
CREATE TABLE IF NOT EXISTS blocks(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(200) NULL,body MEDIUMTEXT NULL,page VARCHAR(30) NOT NULL DEFAULT 'home',position VARCHAR(30) NOT NULL DEFAULT 'after_story',align VARCHAR(10) NOT NULL DEFAULT 'left',style VARCHAR(10) NOT NULL DEFAULT 'plain',sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1);
CREATE TABLE IF NOT EXISTS faqs(id INT AUTO_INCREMENT PRIMARY KEY,question VARCHAR(300) NOT NULL,answer MEDIUMTEXT NULL,sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1);
CREATE TABLE IF NOT EXISTS banners(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(200) NULL,button_text VARCHAR(80) NULL,link VARCHAR(255) NULL,image VARCHAR(255) NULL,sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1);
ALTER TABLE reservations ADD COLUMN email VARCHAR(120) NULL;
ALTER TABLE reservations ADD COLUMN notified_at DATETIME NULL;
ALTER TABLE reservations ADD COLUMN notify_log VARCHAR(255) NULL;
-- (If phpMyAdmin says "Duplicate column name", that column already exists – that is fine.)
