-- Updated Database Schema for E-commerce Platform
-- Based on existing hello.sql with additions for buyer management and order tracking

-- --------------------------------------------------------
-- Table structure for table `buyers` (NEW)
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `buyers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Modifications to existing `orders` table
-- --------------------------------------------------------

ALTER TABLE `orders` 
  ADD COLUMN IF NOT EXISTS `buyer_id` int(11) DEFAULT NULL AFTER `user_id`,
  ADD COLUMN IF NOT EXISTS `order_status` enum('pending','confirmed','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending' AFTER `paid_status`,
  ADD COLUMN IF NOT EXISTS `delivery_address` text AFTER `order_status`,
  ADD COLUMN IF NOT EXISTS `order_notes` text AFTER `delivery_address`,
  ADD COLUMN IF NOT EXISTS `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER `order_notes`,
  ADD COLUMN IF NOT EXISTS `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;

-- Add foreign key for buyer_id
ALTER TABLE `orders` 
  ADD CONSTRAINT `fk_orders_buyer` 
  FOREIGN KEY (`buyer_id`) REFERENCES `buyers`(`id`) 
  ON DELETE SET NULL ON UPDATE CASCADE;

-- --------------------------------------------------------
-- Add indexes for better performance
-- --------------------------------------------------------

ALTER TABLE `orders` ADD INDEX `idx_buyer_id` (`buyer_id`);
ALTER TABLE `orders` ADD INDEX `idx_order_status` (`order_status`);
ALTER TABLE `orders` ADD INDEX `idx_created_at` (`created_at`);

ALTER TABLE `products` ADD INDEX `idx_brand_id` (`brand_id`(255));
ALTER TABLE `products` ADD INDEX `idx_category_id` (`category_id`(255));
ALTER TABLE `products` ADD INDEX `idx_availability` (`availability`);

-- --------------------------------------------------------
-- Sample buyer data for testing
-- --------------------------------------------------------

INSERT INTO `buyers` (`name`, `email`, `password`, `phone`, `address`) VALUES
('Test Buyer', 'buyer@test.com', '$2y$10$mFDpLQ6qtWmZC8onfegK/u9JtUoCrFDeGumQzD/slpJS0at9OEef6', '9876543210', 'Test Address, Delhi'),
('Rahul Sharma', 'rahul@example.com', '$2y$10$mFDpLQ6qtWmZC8onfegK/u9JtUoCrFDeGumQzD/slpJS0at9OEef6', '9876543211', 'Mumbai, Maharashtra');

-- Note: Password is 'admin123' (same hash as in original users table for testing)
