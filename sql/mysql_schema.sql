-- MySQL schema for Catalog application
-- Create database if not exists (change name if you prefer)
CREATE DATABASE IF NOT EXISTS `db_catalog_mysql` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_catalog_mysql`;

-- Products table
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `price` DECIMAL(14,2) DEFAULT '0.00',
  `image_url` TEXT,
  `whatsapp_text` TEXT,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Optional sample data
INSERT INTO `products` (`name`,`description`,`price`,`image_url`,`whatsapp_text`) VALUES
('Kaos Polos Putih','Kaos katun premium, nyaman dipakai sehari-hari.',750000.00,'uploads/products/example-shirt.jpg','Saya mau pesan Kaos Polos Putih ukuran L'),
('Hoodie Hitam','Hoodie fleece tebal, cocok untuk cuaca dingin.',150000.00,'uploads/products/example-hoodie.jpg','Saya mau pesan Hoodie Hitam ukuran M');

-- Settings table
-- Settings table
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `key` VARCHAR(191) NOT NULL,
  `value` TEXT NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Seed some default settings
INSERT INTO `settings` (`key`,`value`) VALUES
('site_title','Katalog'),
('wa_number','6280000000000');

-- End of schema
