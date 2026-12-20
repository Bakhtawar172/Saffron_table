-- ============================================================================
-- SAFFRON TABLE - base schema (rebuilt from what the code expects)
--
-- Import in phpMyAdmin: select database `saffron_table` > Import > this file.
-- THEN import database/saffron_table_demo_data.sql to load the demo menu, etc.
--
-- NOTE: this replaces the default Laravel `users` table (which has different
-- columns than this project uses). Laravel's sessions/cache/jobs tables are kept.
-- ============================================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS users;
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(40) NULL,
  password VARCHAR(255) NOT NULL,
  created TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS settings (
  k VARCHAR(100) NOT NULL PRIMARY KEY,
  v MEDIUMTEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  sort INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  category_id INT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  description TEXT NULL,
  image VARCHAR(255) NULL,
  trending TINYINT NOT NULL DEFAULT 0,
  active TINYINT NOT NULL DEFAULT 1,
  INDEX (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS locations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  address VARCHAR(255) NULL,
  phone VARCHAR(40) NULL,
  map_url VARCHAR(500) NULL,
  image VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  item_id INT NOT NULL,
  rating TINYINT NOT NULL,
  comment TEXT NULL,
  created TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_user_item (user_id, item_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NULL,
  message TEXT NULL,
  created TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  email VARCHAR(120) NULL,
  branch VARCHAR(100) NULL,
  res_date DATE NULL,
  res_time VARCHAR(20) NULL,
  guests INT NOT NULL DEFAULT 1,
  note TEXT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  notified_at DATETIME NULL,
  notify_log VARCHAR(255) NULL,
  created TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(40) NULL,
  address VARCHAR(255) NULL,
  note TEXT NULL,
  items TEXT NULL,
  item_ids VARCHAR(255) NULL,
  total DECIMAL(10,2) NOT NULL DEFAULT 0,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  order_type VARCHAR(20) NOT NULL DEFAULT 'delivery',
  payment_method VARCHAR(20) NOT NULL DEFAULT 'cod',
  payment_status VARCHAR(20) NOT NULL DEFAULT 'unpaid',
  payment_ref VARCHAR(60) NULL,
  paid_at DATETIME NULL,
  source VARCHAR(20) NOT NULL DEFAULT 'restaurant',
  eta_at DATETIME NULL,
  accepted_at DATETIME NULL,
  kitchen_staff_id INT NULL,
  kitchen_supervisor_id INT NULL,
  delivery_staff_id INT NULL,
  delivery_supervisor_id INT NULL,
  prep_eta_at DATETIME NULL,
  prep_started_at DATETIME NULL,
  ready_at DATETIME NULL,
  dispatched_at DATETIME NULL,
  delivered_at DATETIME NULL,
  order_taker_id INT NULL,
  order_taking_supervisor_id INT NULL,
  promised_eta_at DATETIME NULL,
  late_minutes INT NOT NULL DEFAULT 0,
  late_level VARCHAR(20) NOT NULL DEFAULT 'on_time',
  late_reason VARCHAR(255) NULL,
  penalty_amount INT NOT NULL DEFAULT 0,
  penalty_status VARCHAR(20) NULL,
  promised_prep_eta_at DATETIME NULL,
  kitchen_late_minutes INT NOT NULL DEFAULT 0,
  kitchen_late_level VARCHAR(20) NOT NULL DEFAULT 'on_time',
  kitchen_late_reason VARCHAR(255) NULL,
  kitchen_penalty_amount INT NOT NULL DEFAULT 0,
  kitchen_penalty_status VARCHAR(20) NULL,
  created TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (user_id),
  INDEX (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- The tables below are also auto-created by the app; included so everything exists up front.
CREATE TABLE IF NOT EXISTS staff_members(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,role VARCHAR(40) NOT NULL,phone VARCHAR(40) NULL,active TINYINT NOT NULL DEFAULT 1,created TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS order_activity(id INT AUTO_INCREMENT PRIMARY KEY,order_id INT NOT NULL,actor VARCHAR(100) NOT NULL,action VARCHAR(160) NOT NULL,details TEXT NULL,created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(order_id));
CREATE TABLE IF NOT EXISTS kitchen_pin(id INT PRIMARY KEY,pin VARCHAR(255));
CREATE TABLE IF NOT EXISTS delivery_pin(id INT PRIMARY KEY,pin VARCHAR(255));
CREATE TABLE IF NOT EXISTS slides(id INT AUTO_INCREMENT PRIMARY KEY,image VARCHAR(255) NULL,title VARCHAR(200) NULL,subtitle VARCHAR(300) NULL,button_text VARCHAR(80) NULL,button_url VARCHAR(255) NULL,sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1);
CREATE TABLE IF NOT EXISTS blocks(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(200) NULL,body MEDIUMTEXT NULL,page VARCHAR(30) NOT NULL DEFAULT 'home',position VARCHAR(30) NOT NULL DEFAULT 'after_story',align VARCHAR(10) NOT NULL DEFAULT 'left',style VARCHAR(10) NOT NULL DEFAULT 'plain',sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1);
CREATE TABLE IF NOT EXISTS faqs(id INT AUTO_INCREMENT PRIMARY KEY,question VARCHAR(300) NOT NULL,answer MEDIUMTEXT NULL,sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1);
CREATE TABLE IF NOT EXISTS banners(id INT AUTO_INCREMENT PRIMARY KEY,title VARCHAR(200) NULL,button_text VARCHAR(80) NULL,link VARCHAR(255) NULL,image VARCHAR(255) NULL,sort INT NOT NULL DEFAULT 0,active TINYINT NOT NULL DEFAULT 1);
CREATE TABLE IF NOT EXISTS sweet_categories(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,sort INT DEFAULT 0,image VARCHAR(100) NULL,in_tabs TINYINT NOT NULL DEFAULT 1);
CREATE TABLE IF NOT EXISTS sweet_items(id INT AUTO_INCREMENT PRIMARY KEY,category_id INT NOT NULL,name VARCHAR(150) NOT NULL,price DECIMAL(10,2) DEFAULT 0,image VARCHAR(100) NULL,active TINYINT NOT NULL DEFAULT 1);

SET FOREIGN_KEY_CHECKS = 1;
