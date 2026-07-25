-- PG Life Database Schema and Initial Seed Data
-- Database Engine: MySQL / MariaDB

CREATE DATABASE IF NOT EXISTS `pglife` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pglife`;

-- Drop tables if they exist (for clean setup)
DROP TABLE IF EXISTS `interested_users_properties`;
DROP TABLE IF EXISTS `testimonials`;
DROP TABLE IF EXISTS `properties_amenities`;
DROP TABLE IF EXISTS `amenities`;
DROP TABLE IF EXISTS `property_images`;
DROP TABLE IF EXISTS `properties`;
DROP TABLE IF EXISTS `cities`;
DROP TABLE IF EXISTS `users`;

-- 1. Users Table
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(15) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `college` VARCHAR(150) DEFAULT NULL,
  `gender` ENUM('male', 'female', 'other') NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Cities Table
CREATE TABLE `cities` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL UNIQUE,
  `icon_url` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Properties Table
CREATE TABLE `properties` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `city_id` INT NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `gender` ENUM('male', 'female', 'unisex') NOT NULL,
  `rent` INT NOT NULL,
  `rating` DECIMAL(3,1) NOT NULL DEFAULT 4.0,
  `cleans_rating` DECIMAL(3,1) NOT NULL DEFAULT 4.0,
  `food_rating` DECIMAL(3,1) NOT NULL DEFAULT 4.0,
  `safety_rating` DECIMAL(3,1) NOT NULL DEFAULT 4.0,
  FOREIGN KEY (`city_id`) REFERENCES `cities`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Property Images Table
CREATE TABLE `property_images` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `property_id` INT NOT NULL,
  `image_url` VARCHAR(255) NOT NULL,
  FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Amenities Table
CREATE TABLE `amenities` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `type` VARCHAR(50) NOT NULL, -- e.g. 'building', 'common_area', 'bedroom'
  `icon` VARCHAR(100) NOT NULL -- FontAwesome class name
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. Properties_Amenities Pivot Table
CREATE TABLE `properties_amenities` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `property_id` INT NOT NULL,
  `amenity_id` INT NOT NULL,
  FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`amenity_id`) REFERENCES `amenities`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. Testimonials Table
CREATE TABLE `testimonials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `property_id` INT NOT NULL,
  `user_name` VARCHAR(100) NOT NULL,
  `content` TEXT NOT NULL,
  `rating` DECIMAL(3,1) NOT NULL DEFAULT 4.5,
  `user_image` VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 8. Interested Users Properties (Favourites) Table
CREATE TABLE `interested_users_properties` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `property_id` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`property_id`) REFERENCES `properties`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_user_property` (`user_id`, `property_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================================
-- SEED DATA INSERTIONS
-- ========================================================

-- Insert Sample Cities
INSERT INTO `cities` (`id`, `name`, `icon_url`) VALUES
(1, 'Delhi', 'https://images.unsplash.com/photo-1587474260584-136574528ed5?w=500&q=80'),
(2, 'Mumbai', 'https://images.unsplash.com/photo-1570168007204-dfb528c6958f?w=500&q=80'),
(3, 'Bengaluru', 'https://images.unsplash.com/photo-1596176530529-78163a4f7af2?w=500&q=80'),
(4, 'Hyderabad', 'https://images.unsplash.com/photo-1605007493699-af65834f8a00?w=500&q=80');

-- Insert Sample Amenities
INSERT INTO `amenities` (`id`, `name`, `type`, `icon`) VALUES
(1, 'High Speed Wi-Fi', 'common_area', 'fa-wifi'),
(2, 'Air Conditioner', 'bedroom', 'fa-snowflake'),
(3, 'Power Backup', 'building', 'fa-bolt'),
(4, 'RO Water Purifier', 'common_area', 'fa-glass-water'),
(5, 'CCTV & 24/7 Security', 'building', 'fa-shield-halved'),
(6, 'Nutritious Meals', 'common_area', 'fa-utensils'),
(7, 'Housekeeping & Cleaning', 'building', 'fa-broom'),
(8, 'Washing Machine / Laundry', 'common_area', 'fa-shirt'),
(9, 'Smart TV', 'common_area', 'fa-tv'),
(10, 'Gym & Fitness Center', 'building', 'fa-dumbbell');

-- Insert Sample Properties
INSERT INTO `properties` (`id`, `city_id`, `name`, `address`, `description`, `gender`, `rent`, `rating`, `cleans_rating`, `food_rating`, `safety_rating`) VALUES
(1, 2, 'Saxena Student House', 'H-No 412, Near North Campus, Churchgate, Mumbai', 'Premium PG for male students and young professionals. Fully furnished rooms with high-speed internet, air conditioning, and daily housekeeping.', 'male', 12500, 4.8, 4.9, 4.6, 4.9),
(2, 2, 'Navkar Pride Living', 'Plot 18, Opp. Mithibai College, Vile Parle West, Mumbai', 'Luxury PG residence for females offering single and twin sharing AC rooms. Complete 3-tier security, home-cooked food, and laundry facilities.', 'female', 16000, 4.6, 4.8, 4.5, 4.9),
(3, 2, 'St. Xavier Residency', 'Building No. 5, Marine Drive, Mumbai', 'Co-living space located right in the heart of Mumbai. Ideal for university students with modern common areas, gaming zone, and study lounges.', 'unisex', 18500, 4.9, 4.9, 4.8, 5.0),
(4, 1, 'Ganpati PG Residency', 'D-14, Hudson Lane, GTB Nagar, Delhi', 'Student-friendly PG for males near North Campus DU. Spacious ventilated rooms, nutritious veg meals 3 times a day, and fast Wi-Fi.', 'male', 9500, 4.3, 4.2, 4.5, 4.4),
(5, 1, 'Shree Durga Comfort Stays', 'Block C, Lajpat Nagar II, New Delhi', 'Exclusive female PG accommodation with biometric access, attached balconies, high-speed fiber internet, and 24/7 security guard.', 'female', 11000, 4.7, 4.8, 4.6, 4.9),
(6, 3, 'Koramangala Tech Residency', '7th Block, 80 Feet Road, Koramangala, Bengaluru', 'Modern co-living space tailored for IT professionals and college interns. Features dedicated workstation desks, gym, and rooftop lounge.', 'unisex', 14000, 4.7, 4.7, 4.6, 4.8),
(7, 3, 'Indiranagar Classic PG', '12th Main Rd, HAL 2nd Stage, Indiranagar, Bengaluru', 'Well-maintained PG for working men. Located within walking distance of Metro station, major IT parks, and tech hubs.', 'male', 10500, 4.4, 4.5, 4.3, 4.5),
(8, 4, 'Hitech City Elite Living', 'Phase 2, Mindspace Road, Hitech City, Hyderabad', 'Premium unisex PG with modern interiors, daily cleaning, organic meals, power backup, and quiet study environment.', 'unisex', 13000, 4.8, 4.9, 4.7, 4.8);

-- Insert Property Images
INSERT INTO `property_images` (`property_id`, `image_url`) VALUES
(1, 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=800&q=80'),
(1, 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?w=800&q=80'),
(1, 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&q=80'),
(2, 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=800&q=80'),
(2, 'https://images.unsplash.com/photo-1513694203232-719a280e022f?w=800&q=80'),
(3, 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800&q=80'),
(3, 'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&q=80'),
(4, 'https://images.unsplash.com/photo-1540518614846-7eded433c457?w=800&q=80'),
(5, 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=800&q=80'),
(6, 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?w=800&q=80'),
(7, 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=800&q=80'),
(8, 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?w=800&q=80');

-- Associate Amenities with Properties
INSERT INTO `properties_amenities` (`property_id`, `amenity_id`) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5), (1, 6), (1, 7),
(2, 1), (2, 2), (2, 4), (2, 5), (2, 6), (2, 7), (2, 8),
(3, 1), (3, 2), (3, 3), (3, 4), (3, 5), (3, 6), (3, 7), (3, 8), (3, 9), (3, 10),
(4, 1), (4, 3), (4, 4), (4, 6), (4, 7),
(5, 1), (5, 2), (5, 4), (5, 5), (5, 6), (5, 7), (5, 8),
(6, 1), (6, 2), (6, 3), (6, 5), (6, 6), (6, 7), (6, 8), (6, 9), (6, 10),
(7, 1), (7, 3), (7, 4), (7, 6), (7, 7),
(8, 1), (8, 2), (8, 3), (8, 4), (8, 5), (8, 6), (8, 7), (8, 8);

-- Insert Testimonials
INSERT INTO `testimonials` (`property_id`, `user_name`, `content`, `rating`, `user_image`) VALUES
(1, 'Aman Sharma', 'Staying at Saxena Student House has been an incredible experience. The food quality is top-notch and the Wi-Fi is super fast for online classes!', 5.0, 'https://i.pravatar.cc/150?img=11'),
(1, 'Rohan Verma', 'Very clean rooms and helpful staff. Highly recommended for students studying in South/Central Mumbai.', 4.5, 'https://i.pravatar.cc/150?img=12'),
(2, 'Priya Nair', 'As a female student moving to Mumbai for the first time, safety was my priority. Navkar Pride has fantastic 24/7 security and lovely roommate environment.', 5.0, 'https://i.pravatar.cc/150?img=49'),
(3, 'Karan Malhotra', 'The view of Marine Drive from the lounge is unmatched. Great community events every weekend!', 4.9, 'https://i.pravatar.cc/150?img=33'),
(6, 'Sneha Rao', 'Perfect co-living space in Koramangala. High speed internet and great work-from-home setup.', 4.8, 'https://i.pravatar.cc/150?img=47');

-- Insert Sample User (Password: "password123")
INSERT INTO `users` (`id`, `full_name`, `phone`, `email`, `password`, `college`, `gender`) VALUES
(1, 'Rahul Kumar', '9876543210', 'rahul@example.com', '$2y$10$e8w.xL2/VzI9J5KjZpZ1e.Sg.U8jW6R8s9g9e9e9e9e9e9e9e9e9e', 'Delhi University', 'male');

-- Insert Initial Favourites for Sample User
INSERT INTO `interested_users_properties` (`user_id`, `property_id`) VALUES
(1, 1),
(1, 3);
