-- =====================================================================
-- AUTORA — Premium Automotive & Car Showroom Database Schema
-- Hostinger Shared Hosting & Local MySQL 8+ Compatible
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `autora_db` CHARACTER SET utf8mb4 COLLATE utf8mb4;
USE `autora_db`;

-- 1. Admins Table
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `role` VARCHAR(20) DEFAULT 'admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4;

-- Default Admin: admin / admin123 (hashed with password_hash)
INSERT INTO `admins` (`id`, `username`, `password_hash`, `full_name`, `email`, `role`)
VALUES (1, 'admin', '$2y$10$mAy1LwWqUrh0ICeUt4TDXe8EIEnJxITJgwH5.hNwyBl76ys3hjy16', 'AUTORA Director', 'admin@autora-bd.com', 'superadmin')
ON DUPLICATE KEY UPDATE `username`=`username`;

-- 2. Automotive Brands
CREATE TABLE IF NOT EXISTS `brands` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(80) NOT NULL UNIQUE,
  `country` VARCHAR(60) DEFAULT 'Germany',
  `established` INT DEFAULT 1900,
  `description` TEXT,
  `is_featured` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4;

INSERT INTO `brands` (`id`, `name`, `slug`, `country`, `established`, `description`, `is_featured`) VALUES
(1, 'Porsche', 'porsche', 'Germany', 1931, 'Uncompromising German sports engineering and precision performance.', 1),
(2, 'Rolls-Royce', 'rolls-royce', 'United Kingdom', 1904, 'The pinnacle of bespoke luxury, effortless majesty, and silence.', 1),
(3, 'Toyota', 'toyota', 'Japan', 1937, 'Legendary Japanese reliability, flagship off-roaders, and luxury hybrids.', 1),
(4, 'Mercedes-Benz', 'mercedes-benz', 'Germany', 1926, 'The best or nothing. Iconic luxury saloons and high-performance AMG marvels.', 1),
(5, 'BMW', 'bmw', 'Germany', 1916, 'The ultimate driving machine. Cutting-edge dynamics and luxury technology.', 1),
(6, 'Audi', 'audi', 'Germany', 1909, 'Vorsprung durch Technik. Progressive quattro performance and digital luxury.', 1),
(7, 'Lexus', 'lexus', 'Japan', 1989, 'Takumi craftsmanship, sublime refinement, and hybrid durability.', 1),
(8, 'Land Rover', 'land-rover', 'United Kingdom', 1948, 'Peerless British all-terrain capability and commanding luxury presence.', 1),
(9, 'Ferrari', 'ferrari', 'Italy', 1939, 'Italian passion, motorsport heritage, and high-revving supercar performance.', 1),
(10, 'Aston Martin', 'aston-martin', 'United Kingdom', 1913, 'Timeless British elegance, cinematic design, and handcrafted power.', 1),
(11, 'Honda', 'honda', 'Japan', 1948, 'Intelligent Japanese hybrid engineering, urban crossover agility, and reliability.', 1),
(12, 'Nissan', 'nissan', 'Japan', 1933, 'Innovative Japanese e-POWER technology, rugged crossovers, and performance.', 1)
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

-- 3. Vehicle Categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(80) NOT NULL UNIQUE,
  `icon` VARCHAR(50) DEFAULT 'car',
  `description` VARCHAR(255) DEFAULT '',
  `display_order` INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4;

INSERT INTO `categories` (`id`, `name`, `slug`, `icon`, `description`, `display_order`) VALUES
(1, 'Luxury Sedans', 'luxury-sedans', 'shield', 'Prestige executive saloons engineered for effortless chauffeur & driver luxury.', 1),
(2, 'Premium SUVs', 'premium-suvs', 'compass', 'Commanding 4x4 off-road capability fused with opulent flagship comfort.', 2),
(3, 'Sports & Exotics', 'sports-exotics', 'zap', 'High-downforce supercars and track-bred precision instruments.', 3),
(4, 'Hybrid & EV', 'hybrid-ev', 'sparkles', 'Next-generation electrified luxury and zero-emission grand tourers.', 4),
(5, 'VIP MPV & Vans', 'vip-mpv', 'users', 'First-class executive passenger cabins with Ottoman reclining seating.', 5),
(6, 'Japanese Reconditioned', 'japanese-reconditioned', 'award', 'Handpicked Grade 4.5 & 5.0 Tokyo auction units with authentic auction sheets.', 6)
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

-- 4. Vehicles Inventory
CREATE TABLE IF NOT EXISTS `vehicles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL UNIQUE,
  `brand_id` INT NOT NULL,
  `category_id` INT NOT NULL,
  `model` VARCHAR(100) NOT NULL,
  `variant` VARCHAR(100) DEFAULT '',
  `year_manufacture` INT NOT NULL,
  `year_registration` INT DEFAULT NULL,
  `price_bdt` BIGINT NOT NULL,
  `mileage_km` INT DEFAULT 0,
  `fuel_type` VARCHAR(50) DEFAULT 'Petrol',
  `transmission` VARCHAR(50) DEFAULT 'Automatic',
  `engine_cc` INT DEFAULT 3000,
  `body_type` VARCHAR(50) DEFAULT 'SUV',
  `exterior_color` VARCHAR(50) DEFAULT 'Black',
  `interior_color` VARCHAR(50) DEFAULT 'Tan Leather',
  `drive_type` VARCHAR(50) DEFAULT 'AWD',
  `vehicle_condition` ENUM('Brand New', 'Reconditioned', 'Pre-Owned') DEFAULT 'Reconditioned',
  `auction_grade` VARCHAR(10) DEFAULT '5.0',
  `chassis_no` VARCHAR(50) DEFAULT '',
  `description` TEXT,
  `features` JSON,
  `main_image` VARCHAR(255) NOT NULL,
  `is_featured` TINYINT(1) DEFAULT 0,
  `is_popular` TINYINT(1) DEFAULT 0,
  `status` ENUM('Available', 'Booked', 'Sold') DEFAULT 'Available',
  `views` INT DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`brand_id`) REFERENCES `brands`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4;

-- 5. Vehicle Gallery Images
CREATE TABLE IF NOT EXISTS `vehicle_images` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `vehicle_id` INT NOT NULL,
  `image_url` VARCHAR(255) NOT NULL,
  `display_order` INT DEFAULT 0,
  FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4;

-- 6. Test Drive Requests
CREATE TABLE IF NOT EXISTS `test_drive_requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `reference_no` VARCHAR(30) NOT NULL UNIQUE,
  `customer_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(100) DEFAULT '',
  `vehicle_id` INT DEFAULT NULL,
  `preferred_date` DATE NOT NULL,
  `preferred_time` VARCHAR(30) NOT NULL,
  `notes` TEXT,
  `status` ENUM('Pending', 'Confirmed', 'Completed', 'Cancelled') DEFAULT 'Pending',
  `admin_notes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4;

-- 7. Sell Your Car Requests
CREATE TABLE IF NOT EXISTS `sell_car_requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `reference_no` VARCHAR(30) NOT NULL UNIQUE,
  `owner_name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(100) DEFAULT '',
  `brand` VARCHAR(80) NOT NULL,
  `model` VARCHAR(100) NOT NULL,
  `year_manufacture` INT NOT NULL,
  `year_registration` INT DEFAULT NULL,
  `mileage_km` INT NOT NULL,
  `asking_price_bdt` BIGINT NOT NULL,
  `vehicle_condition` VARCHAR(50) DEFAULT 'Used',
  `description` TEXT,
  `photos` JSON,
  `status` ENUM('Pending', 'Under Review', 'Approved', 'Rejected') DEFAULT 'Pending',
  `admin_notes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4;

-- 8. Customer Inquiries
CREATE TABLE IF NOT EXISTS `inquiries` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `reference_no` VARCHAR(30) NOT NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(100) DEFAULT '',
  `subject` VARCHAR(150) DEFAULT 'General Inquiry',
  `message` TEXT NOT NULL,
  `vehicle_id` INT DEFAULT NULL,
  `status` ENUM('New', 'Read', 'Responded') DEFAULT 'New',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4;

-- 9. Testimonials
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_name` VARCHAR(100) NOT NULL,
  `vehicle_name` VARCHAR(120) NOT NULL,
  `rating` INT DEFAULT 5,
  `review_text` TEXT NOT NULL,
  `avatar_url` VARCHAR(255) DEFAULT '',
  `location` VARCHAR(100) DEFAULT 'Dhaka, Bangladesh',
  `is_featured` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4;

-- 10. Blog Posts
CREATE TABLE IF NOT EXISTS `blog_posts` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(220) NOT NULL,
  `slug` VARCHAR(240) NOT NULL UNIQUE,
  `category` VARCHAR(60) DEFAULT 'Automotive News',
  `excerpt` TEXT,
  `content` LONGTEXT,
  `featured_image` VARCHAR(255) NOT NULL,
  `author` VARCHAR(80) DEFAULT 'AUTORA Editorial',
  `views` INT DEFAULT 0,
  `published_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4;

-- 11. Website Settings
CREATE TABLE IF NOT EXISTS `website_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(80) NOT NULL UNIQUE,
  `setting_value` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4;

-- Seed Settings
INSERT INTO `website_settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'AUTORA'),
('tagline', 'Drive Beyond Ordinary.'),
('phone', '+880 1765-571602'),
('whatsapp', '+880 1765-571602'),
('email', 'concierge@autora-bd.com'),
('address_gulshan', 'Road 11, Block D, Gulshan-2, Dhaka 1212, Bangladesh'),
('address_tejgaon', '248/A Tejgaon Industrial Area, Dhaka 1208, Bangladesh'),
('hours', 'Sat – Thu: 10:00 AM – 9:00 PM | Fri: 3:00 PM – 9:00 PM'),
('about_bio', 'AUTORA is Bangladesh\'s leading luxury car showroom and importer, curating world-class Japanese reconditioned and European prestige vehicles for discerning enthusiasts in Dhaka.'),
('facebook_url', 'https://facebook.com/'),
('instagram_url', 'https://instagram.com/'),
('youtube_url', 'https://youtube.com/'),
('linkedin_url', 'https://linkedin.com/')
ON DUPLICATE KEY UPDATE `setting_value`=VALUES(`setting_value`);

-- Seed Seed Testimonials
INSERT INTO `testimonials` (`id`, `customer_name`, `vehicle_name`, `rating`, `review_text`, `location`, `is_featured`) VALUES
(1, 'Barrister Rafiqul Islam', 'Toyota Land Cruiser 300 ZX', 5, 'Acquiring my Land Cruiser 300 ZX through AUTORA was an absolute masterclass in automotive hospitality. The auction sheet was verified 100% authentic and BRTA registration was completed in record time.', 'Gulshan-2, Dhaka', 1),
(2, 'Dr. Sarah Mahmud', 'Porsche Cayenne Turbo', 5, 'The vehicle condition surpassed every showroom in Dhaka. Authentic Japanese auction grade 5.0, pristine cabin, and transparent BDT pricing without hidden overheads.', 'Banani, Dhaka', 1),
(3, 'Tariq Al-Mansoor', 'Mercedes-AMG G63', 5, 'AUTORA delivers a genuine international dealership experience. From the private concierge consultation to the seamless delivery, they are the gold standard in Bangladesh.', 'Baridhara DOHS, Dhaka', 1)
ON DUPLICATE KEY UPDATE `customer_name`=VALUES(`customer_name`);

-- Seed Blog Posts
INSERT INTO `blog_posts` (`id`, `title`, `slug`, `category`, `excerpt`, `content`, `featured_image`, `author`, `published_at`) VALUES
(1, 'Understanding Japanese Auction Sheets: A Buyer’s Guide in Bangladesh', 'understanding-japanese-auction-sheets-guide-bangladesh', 'Buying Guides', 'How to decode auction grades, mileage verification, and interior inspection markers before importing your luxury vehicle.', '<p>When importing a premium vehicle from Japan to Bangladesh, the auction sheet is your most vital credential. Authentic grade 5.0 and 4.5 vehicles represent the pinnacle of mechanical and aesthetic integrity.</p><p>At AUTORA, every vehicle arrives with its verifiable original USS or TAA inspection report, allowing buyers to verify chassis numbers and authentic odometer readings directly from Tokyo auction houses.</p>', 'assets/images/cars/toyota-harrier.jpg', 'AUTORA Concierge', NOW()),
(2, 'The Rise of Luxury Electric Vehicles on Dhaka Roads', 'rise-of-luxury-electric-vehicles-dhaka', 'Automotive News', 'From the Rolls-Royce Spectre to high-voltage European grand tourers, how Bangladesh\'s luxury EV market is shifting.', '<p>The luxury automotive landscape in Dhaka is undergoing a profound paradigm shift. Discerning car enthusiasts are gravitating towards silent torque and zero emissions without sacrificing hand-stitched leather luxury.</p><p>With dedicated fast-charging hubs emerging across Gulshan and Banani, owning an ultra-luxury electric vehicle has evolved from novelty to premier status statement.</p>', 'assets/images/cars/rolls-royce-spectre.jpg', 'AUTORA Editorial', NOW()),
(3, 'Maintenance Masterclass: Protecting Your Exotic Paintwork in Tropical Dhaka', 'protecting-exotic-paintwork-tropical-dhaka', 'Maintenance Tips', 'Essential ceramic coating and climate care regimens to preserve your vehicle\'s finish against Dhaka\'s humid environment.', '<p>Bangladesh\'s high humidity and monsoon climate require meticulous detailing care for high-end automotive finishes. Discover why 9H ceramic glass coatings and temperature-regulated garages are indispensable.</p>', 'assets/images/cars/porsche-gt3rs.jpg', 'Service Specialist', NOW())
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);

-- Seed Vehicles Inventory
INSERT INTO `vehicles` (`id`, `title`, `slug`, `brand_id`, `category_id`, `model`, `variant`, `year_manufacture`, `year_registration`, `price_bdt`, `mileage_km`, `fuel_type`, `transmission`, `engine_cc`, `body_type`, `exterior_color`, `interior_color`, `drive_type`, `vehicle_condition`, `auction_grade`, `chassis_no`, `description`, `features`, `main_image`, `is_featured`, `is_popular`, `status`, `views`) VALUES
(1, 'Porsche 911 GT3 RS (992) Weissach Package', 'porsche-911-gt3-rs-weissach', 1, 3, '911 GT3 RS', 'Weissach Package', 2024, 2024, 48500000, 1200, 'Octane (98+)', '7-Speed Dual Clutch (PDK)', 3996, 'Sports', 'Arctic Grey with Pyro Red Accents', 'Black Race-Tex & Carbon', 'RWD', 'Brand New', 'S (New)', 'WP0AF2A97RS129841', 'The definitive atmospheric track-focused precision supercar. Featuring active DRS aerodynamics, lightweight carbon fiber monocoque elements, magnesium forged center-lock wheels, and a 9,000 RPM naturally aspirated flat-six producing 518 horsepower.', '["Active Aerodynamics DRS", "PCCB Carbon Ceramic Brakes", "Carbon Fiber Bucket Seats", "Front Axle Lift System", "Chrono Package with Lap Trigger", "Bose Surround Sound System", "Roll Cage Preparation"]', 'assets/images/cars/porsche-gt3rs.jpg', 1, 1, 'Available', 342),

(2, 'Rolls-Royce Spectre Bespoke Electric Coupe', 'rolls-royce-spectre-bespoke-coupe', 2, 4, 'Spectre', 'Bespoke Chauffeur Spec', 2024, 2024, 82000000, 850, '100% Electric', 'Direct Drive Seamless', 0, 'Coupe', 'Chartreuse & Black Diamond Two-Tone', 'Grace White & Peony Pink Leather', 'AWD Dual Motor', 'Brand New', 'S (New)', 'SCA684D01RU902144', 'The world’s first ultra-luxury electric super coupe. Delivers waftability beyond measure with planar suspension that reads the road ahead, bespoke starlight headliner extending through illuminated coach doors, and handcrafted lambswool floor rugs.', '["Starlight Headliner & Doors", "Planar Adaptive Air Suspension", "Illuminated Grille with 22 LEDs", "Bespoke 18-Speaker Audio", "Shooting Star Lighting Pattern", "Ventilated Massage Front Seats", "Driver Assistance Suite"]', 'assets/images/cars/rolls-royce-spectre.jpg', 1, 1, 'Available', 510),

(3, 'Toyota Land Cruiser 300 ZX Modellista Aero Edition', 'toyota-land-cruiser-300-zx-modellista', 3, 2, 'Land Cruiser 300', 'ZX Modellista Aero', 2023, 2024, 46000000, 6800, 'Twin-Turbo Petrol', '10-Speed Direct Shift Automatic', 3444, 'SUV', 'Pearl White Crystal Shine', 'Saddle Tan Smooth Leather', 'Full-Time 4WD', 'Reconditioned', '5.0', 'FJA300-0089214', 'The king of luxury all-terrain conquering. Direct import from Japan with full Modellista Aero body styling, dual rear entertainment touchscreens, heated/ventilated 3-row recliners, and Multi-Terrain Monitor with underfloor perspective.', '["Modellista Body Aero Kit", "JBL 14-Speaker Synthesis Audio", "Dual Rear Seat Entertainment", "Cool Box Refrigerator Console", "Multi-Terrain Select with Crawl Control", "360 Panoramic View Monitor", "Sunroof & Wireless Qi Charging"]', 'assets/images/cars/land-cruiser-300.jpg', 1, 1, 'Available', 890),

(4, 'Mercedes-AMG G63 BiTurbo Night Package', 'mercedes-amg-g63-biturbo-night-package', 4, 2, 'G-Class G63', 'AMG Night Package II', 2023, 2024, 54000000, 9200, 'Twin-Turbo V8', 'AMG SPEEDSHIFT TCT 9G', 3982, 'SUV', 'Obsidian Black Metallic', 'Red Pepper & Black Nappa Leather', 'AMG Performance 4MATIC', 'Reconditioned', '5.0', 'W1N4632761X481902', 'Iconic boxy silhouette commanding ultimate road presence in Dhaka. Powered by a handcrafted AMG 4.0L V8 producing 577 HP and 850 Nm of torque, side-exit performance exhaust with valve control, Burmester surround sound, and triple differential locks.', '["AMG Performance Exhaust System", "Burmester Surround Audio", "22-inch AMG Forged Cross-Spoke Wheels", "Triple Locking Differentials", "AMG Carbon Fiber Interior Trim", "Active Multicontour Massage Seats", "Lane Keeping & Blind Spot Assist"]', 'assets/images/cars/mercedes-g63.jpg', 1, 1, 'Available', 675),

(5, 'BMW 740Li M Sport Lounge Chauffeur Suite (G70)', 'bmw-740li-m-sport-lounge-suite', 5, 1, '7 Series (G70)', '740Li M Sport Pro', 2023, 2023, 36500000, 11400, 'Mild Hybrid Petrol Turbo', '8-Speed Steptronic Sport', 2998, 'Sedan', 'Dravit Grey Metallic', 'BMW Individual Merino Amarone', 'RWD', 'Reconditioned', '4.5', 'WBA21EJ02PCL78190', 'The benchmark in executive limousine technology. Features the revolutionary 31.3-inch 8K BMW Theatre Screen folding from the headliner, Bowers & Wilkins Diamond Surround audio, Sky Lounge LED panoramic glass, and rear executive reclining suite.', '["31.3-inch 8K Rear Theatre Screen", "Bowers & Wilkins Diamond Sound", "Sky Lounge Panoramic Roof", "Automatic Comfort Doors", "Executive Lounge Reclining Rear Seat", "BMW Interaction Bar", "Integral Active 4-Wheel Steering"]', 'assets/images/cars/bmw-7-series.jpg', 1, 1, 'Available', 430),

(6, 'Porsche Cayenne Turbo E-Hybrid Coupe', 'porsche-cayenne-turbo-e-hybrid', 1, 2, 'Cayenne Coupe', 'Turbo E-Hybrid GT Package', 2023, 2024, 38000000, 8900, 'Plug-in Hybrid V8', '8-Speed Tiptronic S', 3996, 'SUV', 'Chalk / Crayon', 'Black & Bordeaux Red Bi-Color Leather', 'AWD', 'Reconditioned', '5.0', 'WP1AF2AY4PDA87201', 'Monumental 729 horsepower plug-in hybrid combining pure supercar acceleration with everyday Dhaka usability. 0-100 km/h in 3.7 seconds with pure electric commuting range up to 80 km.', '["Adaptive Air Suspension with PASM", "Porsche Torque Vectoring Plus", "Sport Chrono Package", "Head-Up Display", "Panoramic Fixed Glass Roof", "Soft-Close Doors", "Surround View with Active Parking"]', 'assets/images/cars/porsche-cayenne.jpg', 1, 0, 'Available', 310),

(7, 'Toyota Harrier Z Leather Package Hybrid', 'toyota-harrier-z-leather-hybrid', 3, 2, 'Harrier', 'Z Leather Package (AWD)', 2022, 2023, 8500000, 18500, 'Self-Charging Hybrid', 'e-CVT Electronically Controlled', 2487, 'SUV', 'Precious Black Pearl', 'Brown & Black Heated Leather', 'E-Four Electric 4WD', 'Reconditioned', '4.5', 'AXUH85-0012480', 'The most popular and sophisticated mid-size luxury hybrid SUV for Dhaka professionals. Unbeatable fuel economy, electrochromic dimming panoramic roof, JBL premium audio, and Toyota Safety Sense 2.5 suite.', '["Electrochromic Panoramic Dimming Sunroof", "JBL 9-Speaker Audio & 12.3-inch Display", "Digital Inner Mirror with Front/Rear Camera", "Heated & Ventilated Front Seats", "Power Tailgate with Kick Sensor", "Head-Up Display", "Toyota Safety Sense Suite"]', 'assets/images/cars/toyota-harrier.jpg', 1, 1, 'Available', 940),

(8, 'Lexus LX600 Ultra Luxury VIP 4-Seater Lounge', 'lexus-lx600-ultra-luxury-vip', 7, 2, 'LX600', 'Ultra Luxury VIP 4-Seater', 2023, 2024, 51000000, 7200, 'Twin-Turbo V6', '10-Speed Direct-Shift Automatic', 3444, 'SUV', 'Sonic Titanium', 'Sunflare Semi-Aniline Leather', 'Full-Time 4WD', 'Reconditioned', '5.0', 'JTJHY7AX8N4019283', 'The pinnacle of Japanese VIP transportation. Four individual first-class captain chairs with 48-degree recline, Ottoman footrest, Mark Levinson 25-speaker audio, and hydraulic Active Height Control suspension.', '["VIP 4-Seater Individual Lounge", "Ottoman Seat with Footrest & Massage", "Mark Levinson 25-Speaker Reference Audio", "Active Height Control (AHC) Suspension", "Dual 11.6-inch Rear Displays", "Cooler Console Compartment", "BladeScan Triple LED Headlights"]', 'assets/images/cars/lexus-lx600.jpg', 1, 0, 'Available', 390),

(9, 'Land Rover Defender 110 X-Dynamic SE Urban', 'land-rover-defender-110-x-dynamic', 8, 2, 'Defender 110', 'X-Dynamic SE (P400)', 2023, 2023, 29500000, 14200, 'MHEV Turbocharged Inline-6', '8-Speed Automatic', 2996, 'SUV', 'Carpathian Grey Metallic', 'Ebony Resist & Robustec Seats', 'All-Wheel Drive (AWD)', 'Reconditioned', '4.5', 'SALWR2V45PA108920', 'Rugged, unstoppable heritage modernised into a luxury daily driver. 395 horsepower mild-hybrid powertrain, electronic air suspension, ClearSight ground view cameras, and sliding panoramic roof.', '["Electronic Air Suspension", "Terrain Response 2 System", "ClearSight Rear View & Ground View Cameras", "Meridian Sound System", "Black Exterior Styling Pack", "11.4-inch Pivi Pro Infotainment", "Wade Sensing Sensor"]', 'assets/images/cars/range-rover-defender.jpg', 0, 1, 'Available', 520),

(10, 'Toyota Alphard Executive Lounge 3.5 V6 VIP', 'toyota-alphard-executive-lounge-v6', 3, 5, 'Alphard', 'Executive Lounge', 2023, 2023, 22000000, 12600, '3.5L Quad Cam V6', '8-Speed Super ECT Automatic', 3456, 'VIP MPV', 'White Pearl Crystal Shine', 'Beige Flaxen Semi-Aniline Leather', '4WD', 'Reconditioned', '5.0', 'GGH35W-0048123', 'The undisputed standard of private corporate and diplomatic luxury in Dhaka. Power-extending Ottoman recliners with smartphone table controls, roof-mounted drop-down cinema screen, and privacy blinds.', '["First Class Executive Lounge Recliners", "Power Ottoman with Heated Armrests", "Drop-Down HDMI Rear Cinema Screen", "JBL 17-Speaker Surround Sound", "Twin Moonroof Glass Roofs", "Dual Power Sliding VIP Doors", "Nanoe-X Air Purification System"]', 'assets/images/cars/toyota-alphard.jpg', 0, 1, 'Available', 760),

(11, 'Ferrari SF90 Stradale Assetto Fiorano Hybrid', 'ferrari-sf90-stradale-assetto-fiorano', 9, 3, 'SF90 Stradale', 'Assetto Fiorano', 2023, 2024, 95000000, 800, 'PHEV Twin-Turbo V8 + 3 Motors', '8-Speed Dual-Clutch F1', 3990, 'Sports', 'Rosso Corsa with Silver Livery', 'Nero Leather & Carbon Bucket Seats', 'RAC-e AWD', 'Brand New', 'S (New)', 'ZFF94NHA3P0281920', '1,000 metric horsepower flagship Ferrari hypercar. Accelerates 0-100 km/h in 2.5 seconds with three electric motors assisting a 780 HP twin-turbo V8. Multimatic track shock absorbers and carbon aerodynamic wing.', '["Assetto Fiorano Track Package", "Multimatic Shock Absorbers", "High Downforce Carbon Rear Spoiler", "F1 Traction Control & eSSC", "Carbon Ceramic Matrix Brakes", "Full Carbon Interior Package", "16-inch Curved Digital Instrument Display"]', 'assets/images/cars/ferrari-sf90.jpg', 1, 1, 'Available', 810),

(12, 'Aston Martin DB12 Super Tourer V8', 'aston-martin-db12-super-tourer', 10, 3, 'DB12', 'Super Tourer', 2024, 2024, 68000000, 500, 'Twin-Turbo AMG V8', '8-Speed Automatic with Paddle Shift', 3982, 'Sports', 'Iridescent Emerald Green', 'Oxford Tan & Forest Green Hand-Stitched', 'RWD', 'Brand New', 'S (New)', 'SCFRMBBY0R8012948', 'The world’s first defined Super Tourer. 671 horsepower twin-turbo V8 propelling you to 325 km/h in handcrafted British elegance. Features Aston Martin’s bespoke in-house digital ecosystem and Bowers & Wilkins audio.', '["Bowers & Wilkins 15-Speaker Audio", "Electronic Rear Differential (E-Diff)", "Intelligent Adaptive Damping", "Hand-Crafted Bridge of Weir Leather", "21-inch Forged Alloy Wheels", "360 3D Surround Camera", "Carbon Ceramic Brake Option"]', 'assets/images/cars/aston-martin.jpg', 1, 0, 'Available', 480)
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);

(13, 'Honda Vezel e:HEV Z Package Hybrid', 'honda-vezel-ehev-z-hybrid', 11, 2, 'Vezel', 'e:HEV Z Package', 2022, 2023, 3850000, 24000, 'Self-Charging Hybrid', 'e-CVT Automatic', 1498, 'SUV', 'Crystal Black Pearl', 'Prime Smooth Black Fabric/Leather', 'FWD', 'Pre-Owned', '4.5', 'RV5-1029481', 'One of Dhaka\'s most cherished urban luxury crossovers. Dual-motor e:HEV hybrid powertrain delivering remarkable 24 km/L fuel efficiency, Honda SENSING driver assistance, power tailgate, and pristine condition.', '["Honda SENSING Active Safety", "Hands-Free Power Tailgate", "Apple CarPlay & Android Auto", "Heated Front Seats", "LED Sequential Headlights", "Brake Hold & Electronic Parking Brake"]', 'assets/images/cars/toyota-harrier.jpg', 0, 1, 'Available', 410),

(14, 'Toyota Premio F EX Package Premium', 'toyota-premio-f-ex-package', 3, 1, 'Premio', 'F EX Package', 2020, 2021, 3400000, 38000, 'Octane (Petrol)', 'Super CVT-i', 1496, 'Sedan', 'Pearl White Mica', 'Beige Italian Leather Finish', 'FF Front-Wheel Drive', 'Pre-Owned', '4.5', 'NZT260-312984', 'The golden standard of executive sedan comfort and resale value in Bangladesh. Features luxury woodgrain dashboard accents, push-start smart key, power driver seat, and genuine verified BRTA papers in Dhaka.', '["Push Start Smart Key System", "Power Adjustable Driver Seat", "Woodgrain Interior Trim", "Nanoe Climate Control Air Purifier", "Auto Retractable Mirrors", "Rear Sunshade & Privacy Tint"]', 'assets/images/cars/bmw-7-series.jpg', 0, 1, 'Available', 620),

(15, 'Nissan X-Trail 20Xi Hybrid 4WD Emergency Brake', 'nissan-xtrail-20xi-hybrid-4wd', 12, 2, 'X-Trail', '20Xi Hybrid 4WD', 2021, 2022, 4650000, 29000, 'Intelligent Hybrid Dual Clutch', 'Xtronic CVT with 7-Speed Manual Mode', 1997, 'SUV', 'Diamond Black Metallic', 'Waterproof Ultra-Durable Black Seats', 'Intelligent 4x4-i', 'Pre-Owned', '4.5', 'HT32-108920', 'Spacious, high-clearance Japanese SUV designed for all Bangladeshi terrain. Intelligent 4x4 system, ProPILOT semi-autonomous driving assist, 360 around-view monitor, and panoramic power sunroof.', '["Intelligent 4x4-i System", "ProPILOT Driver Assist", "Around View 360 Camera", "Panoramic Power Sunroof", "Motion Activated Power Liftgate", "Waterproof Cargo Floor"]', 'assets/images/cars/range-rover-defender.jpg', 0, 1, 'Available', 380),

(16, 'Audi Q5 45 TFSI Quattro S-Line Prestige', 'audi-q5-45-tfsi-quattro-s-line', 6, 2, 'Q5', '45 TFSI Quattro S-Line', 2022, 2023, 9200000, 16000, 'Turbocharged Direct Injection Petrol', '7-Speed S Tronic Dual-Clutch', 1984, 'SUV', 'Navarra Blue Metallic', 'Rotor Gray Fine Nappa Leather with S-Embossing', 'Quattro with Ultra Technology', 'Pre-Owned', '5.0', 'WA1B4AFY9N201948', 'Sophisticated German luxury SUV combining 261 horsepower turbocharged punch with legendary Quattro all-weather grip. Matrix-design LED headlights, Bang & Olufsen 3D sound system, and Audi Virtual Cockpit Plus.', '["Bang & Olufsen 19-Speaker 3D Sound", "Audi Virtual Cockpit Plus 12.3-inch", "Matrix-Design LED Headlights", "Panoramic Sunroof with Power Shade", "Adaptive Cruise Control with Traffic Jam Assist", "20-inch 5-Arm Offroad Design Wheels"]', 'assets/images/cars/porsche-cayenne.jpg', 0, 1, 'Available', 290)
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);
