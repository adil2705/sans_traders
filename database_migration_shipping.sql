-- Migration to add shipping details to orders table
ALTER TABLE `orders`
ADD COLUMN `shipping_name` VARCHAR(255) DEFAULT NULL AFTER `delivery_address`,
ADD COLUMN `shipping_phone` VARCHAR(20) DEFAULT NULL AFTER `shipping_name`;
