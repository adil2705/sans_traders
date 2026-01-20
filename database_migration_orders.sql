-- Migration script to add missing fields to orders table
-- Run this script in your MySQL database

ALTER TABLE `orders` 
ADD COLUMN `buyer_id` INT(11) DEFAULT NULL AFTER `user_id`,
ADD COLUMN `order_status` VARCHAR(50) DEFAULT 'pending' AFTER `buyer_id`,
ADD COLUMN `delivery_address` TEXT DEFAULT NULL AFTER `order_status`,
ADD COLUMN `order_notes` TEXT DEFAULT NULL AFTER `delivery_address`,
ADD COLUMN `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `order_notes`;

-- Add index for better performance
ALTER TABLE `orders` ADD INDEX `idx_buyer_id` (`buyer_id`);
ALTER TABLE `orders` ADD INDEX `idx_order_status` (`order_status`);
ALTER TABLE `orders` ADD INDEX `idx_created_at` (`created_at`);

-- Update existing orders with created_at based on date_time
UPDATE `orders` SET `created_at` = FROM_UNIXTIME(`date_time`) WHERE `date_time` != '';
