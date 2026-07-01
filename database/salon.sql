-- Premium Beauty Salon & Spa Database Schema
-- Database: salon_db

CREATE DATABASE IF NOT EXISTS `salon_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `salon_db`;

-- Users Table
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `role` ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membership Plans Table
CREATE TABLE IF NOT EXISTS `membership_plans` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(50) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `duration_days` INT NOT NULL,
  `discounts_percent` INT DEFAULT 0,
  `priority_booking` TINYINT(1) DEFAULT 0,
  `reward_points` INT DEFAULT 0,
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Customers Table
CREATE TABLE IF NOT EXISTS `customers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `address` TEXT DEFAULT NULL,
  `dob` DATE DEFAULT NULL,
  `membership_plan_id` INT DEFAULT NULL,
  `membership_status` ENUM('active', 'expired', 'none') DEFAULT 'none',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`membership_plan_id`) REFERENCES `membership_plans`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Stylists Table
CREATE TABLE IF NOT EXISTS `stylists` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `experience` VARCHAR(50) NOT NULL,
  `specialization` VARCHAR(100) NOT NULL,
  `photo` VARCHAR(255) DEFAULT NULL,
  `bio` TEXT DEFAULT NULL,
  `instagram` VARCHAR(255) DEFAULT NULL,
  `facebook` VARCHAR(255) DEFAULT NULL,
  `twitter` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Service Categories Table
CREATE TABLE IF NOT EXISTS `service_categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `description` TEXT DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Services Table
CREATE TABLE IF NOT EXISTS `services` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `duration_mins` INT NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `rating` DECIMAL(3,2) DEFAULT 5.00,
  `image` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `service_categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Memberships (Subscriptions History) Table
CREATE TABLE IF NOT EXISTS `memberships` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_id` INT NOT NULL,
  `plan_id` INT NOT NULL,
  `start_date` DATE NOT NULL,
  `end_date` DATE NOT NULL,
  `status` ENUM('active', 'expired', 'cancelled') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`plan_id`) REFERENCES `membership_plans`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Appointments Table
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_id` INT NOT NULL,
  `service_id` INT NOT NULL,
  `stylist_id` INT NOT NULL,
  `appointment_date` DATE NOT NULL,
  `appointment_time` TIME NOT NULL,
  `status` ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`service_id`) REFERENCES `services`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`stylist_id`) REFERENCES `stylists`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products Table
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `rating` DECIMAL(3,2) DEFAULT 5.00,
  `stock` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Gallery Table
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(100) DEFAULT NULL,
  `image` VARCHAR(255) NOT NULL,
  `category` VARCHAR(50) NOT NULL, -- 'hair', 'bridal', 'skin', 'nails', 'spa', 'interior'
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Blog Posts Table
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(200) NOT NULL UNIQUE,
  `content` TEXT NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `author` VARCHAR(100) DEFAULT 'Senior Stylist',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Testimonials Table
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_name` VARCHAR(100) NOT NULL,
  `customer_photo` VARCHAR(255) DEFAULT NULL,
  `review` TEXT NOT NULL,
  `rating` INT NOT NULL DEFAULT 5,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact Messages Table
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('unread', 'read') DEFAULT 'unread',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Special Offers Table
CREATE TABLE IF NOT EXISTS `offers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `code` VARCHAR(20) NOT NULL UNIQUE,
  `discount_percent` INT NOT NULL,
  `valid_until` DATE NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Website Settings Table
CREATE TABLE IF NOT EXISTS `website_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(50) NOT NULL UNIQUE,
  `setting_value` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- SEED DATA
-- ==========================================

-- Seed Website Settings
INSERT INTO `website_settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'Aura Premium Salon & Spa'),
('contact_email', 'info@aurapremiumsalon.com'),
('contact_phone', '+91 98765 43210'),
('address', 'Luxe Plaza, Ground Floor, Sector 50, Gurgaon, Haryana - 122018'),
('business_hours', 'Monday - Sunday: 9:00 AM - 9:00 PM'),
('maps_embed_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3508.57467657969!2d77.06734181507817!3d28.432070382496923!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d18e87df57cf7%3A0x600f135b1d3d6e1b!2sGurgaon!5e0!3m2!1sen!2sin!4v1620000000000!5m2!1sen!2sin');

-- Seed Admin User (password is 'admin123')
INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `role`) VALUES
(1, 'Aura Admin', 'admin@premiumsalon.com', '$2y$12$YkA/ROTDemeDw8A2HICoJ.48nCt3QMAImstfXOujPyWVFjo8e4MZS', '+91 99999 88888', 'admin');

-- Seed Service Categories
INSERT INTO `service_categories` (`id`, `name`, `slug`, `description`, `image`) VALUES
(1, 'Hair Services', 'hair-services', 'Luxury haircuts, treatments, and styling using premium products like L\'Oreal Professional and Kérastase.', 'hair_services.webp'),
(2, 'Skin Care', 'skin-care', 'High-end facials, peels, and anti-aging treatments customized to your skin type.', 'skin_care.webp'),
(3, 'Spa & Aromatherapy', 'spa-aromatherapy', 'Rejuvenating body massages, steam therapies, and spa rituals designed to melt stress away.', 'spa_services.webp'),
(4, 'Nail Care', 'nail-care', 'Flawless manicures, pedicures, extensions, and nail art using premium, toxin-free polishes.', 'nail_services.webp'),
(5, 'Bridal & Party Makeup', 'bridal-makeup', 'Luxury HD and Airbrush makeup by certified professional artists for your special moments.', 'bridal_services.webp');

-- Seed Services
INSERT INTO `services` (`category_id`, `name`, `description`, `duration_mins`, `price`, `rating`, `image`) VALUES
-- Hair Services
(1, 'Precision Hair Cut', 'Customized styling consult, premium wash, precision cut, and blow-dry style.', 45, 1200.00, 4.90, 'hair_cut.webp'),
(2, 'Luxury Hair Spa', 'Deep conditioning ritual using Kérastase with scalp massage and steam treatment.', 60, 2500.00, 4.80, 'hair_spa.webp'),
(3, 'Balayage Hair Color', 'Premium hand-painted highlights tailored to your features, using ammonia-free colors.', 180, 7500.00, 4.95, 'hair_color.webp'),
(4, 'Keratin Smoothing Treatment', 'Advanced frizz-taming protein formula for silky, smooth, and manageable locks.', 150, 6500.00, 4.85, 'keratin.webp'),
-- Skin Care
(2, 'Hydra Facial Premium', 'Deep exfoliation, hydration infusion, and cell renewal technology for glowing skin.', 60, 4500.00, 4.90, 'hydra_facial.webp'),
(2, 'Gold Radiance Facial', '24k gold leaf skin enrichment for cell regeneration, firming, and bright glow.', 75, 3500.00, 4.75, 'gold_facial.webp'),
(2, 'Diamond Radiance Facial', 'Micro-dermabrasion effect facial with real diamond dust scrub and glow serum.', 75, 4000.00, 4.80, 'diamond_facial.webp'),
-- Spa
(3, 'Deep Tissue Aroma Massage', 'Therapeutic body treatment using custom luxury essential oil blends.', 75, 3200.00, 4.90, 'spa_massage.webp'),
(3, 'Swedish Relaxation Spa', 'Calming full-body massage with long, gliding strokes to improve circulation.', 60, 2800.00, 4.85, 'swedish_spa.webp'),
-- Nails
(4, 'Luxurious Manicure & Pedicure', 'Spa grade hand and foot soak, organic scrub, massage, and expert polish finish.', 90, 1800.00, 4.70, 'mani_pedi.webp'),
(4, 'Gel Nail Extensions', 'Full set premium UV gel extensions with custom length and glossy polish.', 120, 2500.00, 4.80, 'gel_extensions.webp'),
-- Bridal
(5, 'HD Bridal Makeup & Styling', 'High Definition makeup, hair styling, draping, and luxury lashes by senior artist.', 240, 15000.00, 5.00, 'bridal_makeup.webp'),
(5, 'Airbrush Party Makeup', 'Flawless airbrush base, eye styling, lashes, and hair styling for premium occasions.', 120, 8000.00, 4.90, 'party_makeup.webp');

-- Seed Membership Plans
INSERT INTO `membership_plans` (`id`, `name`, `price`, `duration_days`, `discounts_percent`, `priority_booking`, `reward_points`, `description`) VALUES
(1, 'Silver Membership', 1999.00, 365, 10, 0, 500, 'Enjoy 10% discount on all salon services, birthday gift voucher, and 500 reward signup points.'),
(2, 'Gold Membership', 4999.00, 365, 15, 1, 1500, 'Enjoy 15% discount on all services and retail products, priority booking, birthday treats, and 1500 signup points.'),
(3, 'Platinum Membership', 9999.00, 365, 20, 1, 4000, 'Our top-tier status. Enjoy 20% discount on all services, complimentary steam sessions, free birthday makeover, priority booking, and 4000 reward points.');

-- Seed Stylists
INSERT INTO `stylists` (`id`, `name`, `experience`, `specialization`, `photo`, `bio`, `instagram`, `facebook`, `twitter`) VALUES
(1, 'Alexander Vance', '12 Years', 'Senior Hair Sculptor & Color Expert', 'alexander.webp', 'Alexander trained at Toni & Guy London. He specializes in bespoke haircuts and advanced balayage techniques.', '@alex_hairart', 'facebook.com/alexvance', 'twitter.com/alexhair'),
(2, 'Sophia Loren', '8 Years', 'Master Esthetician & Skin Therapist', 'sophia.webp', 'Sophia holds a post-graduate degree in Clinical Cosmetology. She is our lead specialist for Hydra Facials and peels.', '@sophia_skinbeauty', 'facebook.com/sophiaskin', 'twitter.com/sophiaskin'),
(3, 'Elena Rostova', '10 Years', 'Celebrity Makeup Artist', 'elena.webp', 'Elena has worked with runway models and national celebrities. Her HD and airbrush bridal look is renowned.', '@elena_makeup_glam', 'facebook.com/elenarostova', 'twitter.com/elenamakeup'),
(4, 'Marcus Thorne', '7 Years', 'Therapeutic Spa Specialist', 'marcus.webp', 'Marcus specializes in deep tissue, reflexology, and eastern aromatherapy massage styles.', '@marcus_wellness', 'facebook.com/marcuswellness', 'twitter.com/marcusspa');

-- Seed Products
INSERT INTO `products` (`name`, `description`, `price`, `image`, `rating`, `stock`) VALUES
('Kérastase Nutritive Shampoo', 'High-nourishing shampoo for dry, sensitized hair.', 2800.00, 'prod_shampoo.webp', 4.90, 15),
('L\'Oreal Professionnel Hair Mask', 'Deep repairing cream masque for damaged hair.', 1200.00, 'prod_mask.webp', 4.80, 20),
('Luxury Argan Nourishing Oil', 'Premium pure organic argan oil elixir for hair and skin shine.', 2200.00, 'prod_oil.webp', 4.95, 10),
('Hydrating Vitamin C Glow Serum', 'High concentration skin brightening antioxidant serum.', 1800.00, 'prod_serum.webp', 4.70, 25);

-- Seed Offers
INSERT INTO `offers` (`title`, `description`, `code`, `discount_percent`, `valid_until`, `image`) VALUES
('Bridal Glow Package', 'Get flat 25% off when booking Bridal HD Makeup along with Gold Facial.', 'GLOWBRIDAL', 25, '2026-12-31', 'offer_bridal.webp'),
('First Time Pampering', 'Pamper yourself. Save 15% on your very first appointment.', 'AURA15', 15, '2026-10-31', 'offer_first.webp'),
('Midweek Spa Escape', 'Flat 20% off on all Spa and Aromatherapy services booked on Tue-Thu.', 'RELAXWEEK', 20, '2026-09-30', 'offer_spa.webp');

-- Seed Testimonials
INSERT INTO `testimonials` (`customer_name`, `customer_photo`, `review`, `rating`) VALUES
('Aishwarya R.', 'review_1.webp', 'Aura is the absolute peak of luxury. Alexander gave me the most stunning balayage. I felt pampered from the moment I walked in.', 5),
('Priya Sharma', 'review_2.webp', 'I booked Elena for my wedding HD makeup and she did wonders. The makeup was natural, glowing, and stayed flawless all night!', 5),
('Rohit Mehta', 'review_3.webp', 'Their Deep Tissue Massage by Marcus is incredibly relaxing. The ambiance has soft lighting, calming scents, and absolute silence.', 5);

-- Seed Gallery
INSERT INTO `gallery` (`title`, `image`, `category`) VALUES
('Precision Blonde Balayage', 'gal_hair1.webp', 'hair'),
('Bridal Makeup Transformation', 'gal_bridal1.webp', 'bridal'),
('Luxury Spa Ambience', 'gal_interior1.webp', 'interior'),
('Premium Nail Art Design', 'gal_nails1.webp', 'nails'),
('Hydra Facial Treatment', 'gal_skin1.webp', 'skin'),
('Classic French Manicure', 'gal_nails2.webp', 'nails'),
('Signature Spa Room', 'gal_interior2.webp', 'interior');

-- Seed Blog Posts
INSERT INTO `blog_posts` (`title`, `slug`, `content`, `image`, `author`) VALUES
('5 Essential Skincare Routines for Summer Glow', 'skincare-routines-summer-glow', 'As the heat increases, keeping your skin hydrated and protected is crucial. Learn the 5 step skincare routine containing vitamin C, double-cleansing, and proper sun block layers recommended by our master esthetician Sophia Loren.', 'blog_skin.webp', 'Sophia Loren'),
('Choosing Between HD and Airbrush Bridal Makeup', 'hd-vs-airbrush-bridal-makeup', 'Your wedding day is one of the most photographed events of your life. Learn the exact difference between High-Definition (HD) brush-applied makeup and micro-droplet Airbrush makeup, and which one fits your skin texture perfectly.', 'blog_makeup.webp', 'Elena Rostova'),
('Kérastase vs Olaplex: The Ultimate Hair Spa Battle', 'kerastase-vs-olaplex-hair-spa', 'Wondering which luxury treatment will save your damaged or colored locks? We break down the structural bonding formulas of Olaplex and the nutrient-rich hydration rituals of Kérastase to help you decide.', 'blog_hair.webp', 'Alexander Vance');
