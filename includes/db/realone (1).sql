-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 15, 2025 at 11:24 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `realone`
--
CREATE DATABASE IF NOT EXISTS `realone` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `realone`;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `admin_id` int NOT NULL AUTO_INCREMENT,
  `admin_name` varchar(100) NOT NULL,
  `admin_email` varchar(150) NOT NULL,
  `admin_password` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `profile` varchar(255) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Offline',
  PRIMARY KEY (`admin_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`, `created_at`, `profile`, `status`) VALUES
(2, 'Samuel T Thomas', 'tripura090103@gmail.com', '$2y$10$BrGyMXXMlQ9RNufiq99Ouu/MeBsXaZEB8rskDDnLR1CT95wBvbVq2', '2025-09-04 03:22:11', '', 'Active'),
(3, 'Samuel', 'samuel2002@gmail.com', '$2y$10$rwyq55.LuTD6lcqDjrcSz./OnVXAR3wQXDsk/L63.gFPELJbNaWBu', '2025-11-15 11:12:53', '', 'Active'),
(4, 'AnandhuKrishna M K', 'anandhu@gmail.com', '$2y$10$Q6spTin.7apjH0ONVGAz0eQAjSZsImMWwV.2.mMDajnOCRn5gqoPC', '2025-11-15 11:14:32', '', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `cart_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int DEFAULT '1',
  `image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`cart_id`),
  KEY `product_id` (`product_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `product_id`, `product_name`, `category_id`, `price`, `quantity`, `image`) VALUES
(38, 6, 22, 'TAIYO Aini fish food , Fast Red 330g', 15, 229.00, 1, 'taiyo100g.jpg'),
(62, 17, 23, 'TAIYO Aini Fish food ,Gold 330g', 15, 240.00, 1, 'taiyo330g.jpg'),
(63, 17, 24, 'Raifest ', 15, 250.00, 1, 'rai3.jpg'),
(74, 18, 23, 'TAIYO Aini Fish food ,Gold 330g', 15, 240.00, 2, 'taiyo330g.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(150) NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(7, 'Cats Accessories'),
(6, 'Dogs Accessories'),
(5, 'Tanks'),
(9, 'Plant'),
(10, 'Cages'),
(11, 'Filters'),
(12, 'Led\'s'),
(13, 'Decors'),
(14, 'Drift woods & Stones'),
(15, 'Fish Foods'),
(16, 'Shampoo\'s');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

DROP TABLE IF EXISTS `complaints`;
CREATE TABLE IF NOT EXISTS `complaints` (
  `complaint_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `complaint_subject` varchar(255) NOT NULL,
  `complaint_description` text NOT NULL,
  `complaint_status` enum('Pending','Resolved','Rejected') DEFAULT 'Pending',
  `complaint_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `product_id` int DEFAULT NULL,
  PRIMARY KEY (`complaint_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `enquiries`
--

DROP TABLE IF EXISTS `enquiries`;
CREATE TABLE IF NOT EXISTS `enquiries` (
  `enquiry_id` int NOT NULL AUTO_INCREMENT,
  `user_email` varchar(150) NOT NULL,
  `description` text,
  `user_name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`enquiry_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `order_items_id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int NOT NULL,
  `ordered_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `payment_status` varchar(100) DEFAULT 'Pending',
  `delivery_status` varchar(100) DEFAULT 'Pending',
  PRIMARY KEY (`order_items_id`),
  KEY `order_id` (`order_id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_items_id`, `order_id`, `user_id`, `product_id`, `product_name`, `image`, `price`, `quantity`, `ordered_at`, `payment_status`, `delivery_status`) VALUES
(32, 27, 18, 23, 'TAIYO Aini Fish food ,Gold 330g', 'taiyo330g.jpg', 240.00, 2, '2025-10-31 10:59:57', 'Cash on delivery', 'Cancelled'),
(31, 26, 17, 23, 'TAIYO Aini Fish food ,Gold 330g', 'taiyo330g.jpg', 240.00, 1, '2025-10-15 18:05:09', 'Cash on delivery', 'Pending'),
(30, 25, 15, 23, 'TAIYO Aini Fish food ,Gold 330g', 'taiyo330g.jpg', 240.00, 1, '2025-10-01 12:34:52', 'Cash on delivery', 'Pending'),
(28, 24, 15, 24, 'Raifest ', 'rai3.jpg', 250.00, 1, '2025-10-01 12:27:05', 'Paid via Card', 'Shipped'),
(29, 25, 15, 22, 'TAIYO Aini fish food , Fast Red 330g', 'taiyo100g.jpg', 229.00, 1, '2025-10-01 12:34:52', 'Cash on delivery', 'Pending'),
(27, 24, 15, 23, 'TAIYO Aini Fish food ,Gold 330g', 'taiyo330g.jpg', 240.00, 1, '2025-10-01 12:27:05', 'Paid via Card', 'Delivered');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `product_id` int NOT NULL AUTO_INCREMENT,
  `product_name` varchar(150) NOT NULL,
  `price` varchar(100) NOT NULL,
  `description` text,
  `stock` varchar(100) NOT NULL,
  `stock_status` varchar(100) DEFAULT 'ON Stock',
  `image` varchar(255) NOT NULL,
  `category_id` int DEFAULT NULL,
  `added_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `sub_category_id` int DEFAULT NULL,
  PRIMARY KEY (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `price`, `description`, `stock`, `stock_status`, `image`, `category_id`, `added_at`, `sub_category_id`) VALUES
(22, 'TAIYO Aini fish food , Fast Red 330g', '229', 'Brand	Taiyo\r\nFlavour	Seafood\r\nAge Range (Description)	All Life Stages\r\nItem Form	Pellet\r\nSpecific Uses For Product	Growth, Nutrition\r\nSpecial Ingredients	fish meal, shrimp meal\r\nNet Quantity	363.0 gram\r\nNumber of Items	1\r\nPackage Information	Bottle\r\nItem Weight	363 Grams', '40', 'On Stock', 'taiyo100g.jpg', 15, '2025-09-11 18:51:54', 16),
(23, 'TAIYO Aini Fish food ,Gold 330g', '240', 'Brand	TAIYO\r\nFlavour	Fish\r\nAge Range (Description)	All Life Stages\r\nItem Form	Pellet\r\nSpecific Uses For Product	Digestive Health\r\nSpecial Ingredients	White Fish meal and Spirulina\r\nNet Quantity	363.0 gram\r\nNumber of Items	1\r\nItem Weight	430 g\r\nBreed Recommendation	arowana, flower horn, oscar, parrots\r\n\r\nComplete nutritional fish food\r\nColor Enhancing formula\r\nEnrich with Carotene\r\nManufactured by automation from select ingredients under strict quality control\r\nFeed at least 2 to 3 times daily as much as your fish will consume within a few minutes', '282', 'On Stock', 'taiyo330g.jpg', 15, '2025-09-11 18:54:58', 16),
(24, 'Raifest ', '250', 'Raifest Premium Fish Food (cichlid Pellets) -60Gm, for all cichild varieties\r\n\r\nRaifest Fish Food is carefully designed with contributions from eminent scientists to naturally promote colors and growth of ornamental fishes.\r\n\r\nIts made with natural ingredients that helps in resolving digestion issues and improves metabolism. It maintains the natural colour and shape of ornamental fishes and also contains clean water formula which prevents your fish tank from getting cloudy.', '53', 'On Stock', 'rai3.jpg', 15, '2025-09-12 15:06:25', 19),
(26, 'The DDS Store Breakaway Cat Collar With Bell, Adjustable Cat Collars Cute Kitty Safety Collars', '540', 'Adjustable for perfect fit Soft yet durable webbing Splice cut for improve pet comfort 9-14-Inch in length, 1/2 inch in width The plastic snap buckle on the collar.', '324', 'ON Stock', 'coll.jpeg', 7, '2025-11-03 17:57:02', 2),
(27, '3 Stems Limnophila Aromatica! Live Aquarium Plants! Free S/H! Live Aquatic Plants!', '1200', 'In this listing you will receive 3 freshly cut trimmings of Limnophila aromatica from my personal planted tanks. This is one of my all time favorite stem plants. Beautiful colorful plant! All the plants that I list for sale are grown submersed under water. Not like the majority of the sellers online or at your local fish where they order immersed grown plants which are grown outside of water to make them easier to grow and sale.And you also will have to transition those plants to get to there real underwater look. Aquarium plants that are grown out of the water looks nothing like there real underwater form.I do have other beautiful live aquarium plants listed so please check them out!small cuttings!!!Freshwater plants!!!!These cuttings will be at least 2 inches long each.Free First Class shipping!!!! Because their live plants and I only ship on Mondays-Wednesday for best shipping results.Shipping update!!!! Ever since usps has replaced first class mail with ground advantage a lot of my customers has been informing me that packages are taking longer than usual to arrive.Free shipping with me is with ground advantage now since first class has been replaced. It is out of my control how long usps takes to get the item to you so if the plants arrives in bad conditions I cannot control that. I will only send replacements as long as you pay for priority shipping.So I highly recommend everyone to upgrade their orders to priority 2-3 days. Shipping is also very expensive nowadays. I apologize for any inconvenience. I highly recommend upgrading to priority shipping!!! You can purchase the priority upgrade shipping which is listed in my store!!I only ship within the United States!!!! Please do not purchase if you are outside of the United States!!These photos are a sample representation, not the actual plants you will receive. Each plant is different and will vary in size and colors slightly.These are young cuttings. They might come or might not come with roots. Once you plant them and they adjust to your aquarium and under the right parameters they will perk up and color up for you as they grow. DOA (Dead On Arrival) Policy Im also a hobbyist just like everyone else here who are purchasing plants from my store. I send out these plants out alive and healthy I cant control shipping times and delays. We DO NOT guarantee your success in growing, raising, and keeping the plants alive. Once the plants arrive to you alive, it is out of our control if you have success or not in growing these plants as many factors go into having a successful planted tank such as lighting, co2, fertilizer, substrate, etc….These are freshwater live aquarium plants!! Im just trying to keep what I have in stock available for other hobbyist to have and enjoy.Thank you for looking at my listing!!! Learn more about this item', '120', 'ON Stock', 'pl.jpeg', 9, '2025-11-03 17:59:19', 7),
(28, '7 Species 28 Stems Live Aquarium Plants Package! Free S/H Live Aquatic Plants! Colorful!', '3400', 'In this listing you will receive 28 fresh trimmings from my personal aquariums. I have 6 personal planted tanks and they are getting overgrown. These are all grown underwater not like most aquarium plants that you buy online or from your local fish store. They Grow theirs out of the water to make it easier for them to propagate and sale. You have to buy it then transition them to their real look under water. Mines are grown the way there suppose to be. All my cuttings will be at least 2 inches long. Great mix here that will add a lot of colors to your aquarium!! Here is the list and stem numbers you will be receiving.these are small cuttings!!4x Rotala rotundifolia4x rotala colorata4x narrow leaf Ludwigia 4x pearl weed4x Rotala nanjenshan 4x stargrass10x red root floatersawesome variety and colors!!!7 different types of plantsMy plants are high quality!!I posted a few pictures of my actual planted tanks where these plants are coming from. If you have any questions feel free to message me at anytime now! And if your not familiar with these plants you can type in the names online to see additional pictures and information on the plants. My plants are all extremely healthy and hard to find!I only ship on Monday-Wednesday for best results!!!FREE FIRST CLASS SHIPPING!!!With tracking included!!!U.S.A SELLER!!! Ships from CAShipping update!!!! Ever since usps has replaced first class mail with ground advantage a lot of my customers has been informing me that packages are taking longer than usual to arrive.Free shipping with me is with ground advantage now since first class has been replaced. It is out of my control how long usps takes to get the item to you so if the plants arrives in bad conditions I cannot control that. I will only send replacements as long as you pay for priority shipping.So I highly recommend everyone to upgrade their orders to priority 2-3 days. Shipping is also very expensive nowadays. I apologize for any inconvenience. I highly recommend upgrading to priority shipping!!! You can purchase the priority upgrade shipping which is listed in my store!!I only ship within the United States!!!! Please do not purchase if you are outside of the United States!!These photos are a sample representation, not the actual plants you will receive. Each plant is different and will vary in size and colors slightly.These are young cuttings. They might come or might not come with roots. Once you plant them and they adjust to your aquarium and under the right parameters they will perk up and color up for you as they grow. DOA (Dead On Arrival) Policy Im also a hobbyist just like everyone else here who are purchasing plants from my store. I send out these plants out alive and healthy I cant control shipping times and delays. We DO NOT guarantee your success in growing, raising, and keeping the plants alive. Once the plants arrive to you alive, it is out of our control if you have success or not in growing these plants as many factors go into having a successful planted tank such as lighting, co2, fertilizer, substrate, etc….These are freshwater live aquarium plants!! Im just trying to keep what I have in stock available for other hobbyist to have and enjoy.Thank you for looking at my listing!!! Learn more about this item', '40', 'ON Stock', 'hg.jpeg', 9, '2025-11-03 18:01:39', 8),
(29, 'VAYINATO Sunsun HJ-532 Aquarium Internal Filter | 5W | 350L/H | Upto 2.5 ft Tank Power Aquarium', '677', 'Buy VAYINATO Sunsun HJ-532 Aquarium Internal Filter | 5W | 350L/H | Upto 2.5 Ft Tank Power Aquarium Filter for Rs.699 online. VAYINATO Sunsun HJ-532 Aquarium Internal Filter | 5W | 350L/H | Upto 2.5 Ft Tank Power Aquarium Filter at best prices with FREE shipping & cash on delivery. Only Genuine Products. 30 Day Replacement Guarantee', '70', 'ON Stock', 'fl.jpeg', 11, '2025-11-03 18:05:05', 24),
(30, 'SUNSUN Aquarium Internal Filter XQP-500F 6W 500L/Hr Power Aquarium Filter', '1020', 'Buy SUNSUN Aquarium Internal Filter XQP-500F 6W 500L/Hr Power Aquarium Filter for Rs.999 online. SUNSUN Aquarium Internal Filter XQP-500F 6W 500L/Hr Power Aquarium Filter at best prices with FREE shipping & cash on delivery. Only Genuine Products. 30 Day Replacement Guarantee.', '90', 'ON Stock', 'sunsun.jpeg', 11, '2025-11-03 18:15:54', 25),
(31, 'Doggo Bite 30-Inch (30Lx19Wx22H) Foldable Metal Pet Crate/cage/Carrier –Secure & Spacious Cage for 8-17 kg Dogs/Cats, Removable Tray,Portable Carrier,', '3200', 'EXTRA ROOMY DESIGN FOR SMALL TO MEDIUM PETS: This spacious crate measures 30\" L x 19\" W x 22\" H, making it ideal for dogs and cats up to 25–30 lbs (9-12 kg). It provides ample room for your pet to stand, turn, stretch, and relax comfortably during travel or at home.\r\nSTURDY METAL CONSTRUCTION: Made from high-quality metal wire, ensuring durability, stability, and long-term use while keeping your pet secure at all times.\r\nFOLDABLE AND PORTABLE: Easily collapsible for convenient storage and transport—ideal for home use, travel, vet visits, or temporary housing.\r\nREMOVABLE TRAY FOR EASY CLEANING: Equipped with a slide-out bottom tray that simplifies cleaning and maintenance, keeping your pet’s environment hygienic.\r\nENHANCED AIRFLOW AND VISIBILITY: The open wire design offers ample ventilation and allows your pet to stay relaxed while remaining visible at all times.\r\nATTRACTIVE BLUE FINISH: Stylish and functional, the vibrant blue color complements your home décor while adding a fun, modern touch.', '67', 'On Stock', '30L.jpg', 10, '2025-11-03 18:22:01', 17);

-- --------------------------------------------------------

--
-- Table structure for table `product_review`
--

DROP TABLE IF EXISTS `product_review`;
CREATE TABLE IF NOT EXISTS `product_review` (
  `review_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `user_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `description` text,
  `reviewed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`review_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

DROP TABLE IF EXISTS `ratings`;
CREATE TABLE IF NOT EXISTS `ratings` (
  `rating_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `rating` tinyint NOT NULL,
  `rated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`rating_id`),
  UNIQUE KEY `unique_user_product` (`user_id`,`product_id`),
  KEY `product_id` (`product_id`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`rating_id`, `user_id`, `product_id`, `rating`, `rated_at`) VALUES
(31, 18, 22, 1, '2025-10-31 05:38:16'),
(30, 18, 23, 3, '2025-10-31 05:31:08'),
(29, 18, 24, 1, '2025-10-31 05:30:43'),
(28, 15, 22, 1, '2025-10-01 07:04:43'),
(27, 15, 24, 1, '2025-10-01 06:56:50'),
(26, 15, 23, 1, '2025-10-01 06:56:39');

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

DROP TABLE IF EXISTS `sub_categories`;
CREATE TABLE IF NOT EXISTS `sub_categories` (
  `sub_category_id` int NOT NULL AUTO_INCREMENT,
  `category_id` int DEFAULT NULL,
  `sub_category_name` varchar(100) NOT NULL,
  PRIMARY KEY (`sub_category_id`),
  KEY `category_id` (`category_id`)
) ENGINE=MyISAM AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`sub_category_id`, `category_id`, `sub_category_name`) VALUES
(1, 5, 'Mega Tanks'),
(2, 7, 'Cat Collars'),
(3, 6, 'Dog\'s Collars'),
(4, 7, 'Leash\'s'),
(7, 9, 'Low Tech Plants'),
(6, 6, 'Dogs Chain Leash\'s'),
(8, 9, 'High-Tech Plants'),
(9, 5, 'Small Tanks'),
(10, 15, 'Life Aayuh'),
(11, 15, 'Tetra Feeds'),
(12, 13, 'Hide Houses'),
(13, 12, 'Fancy Lamps'),
(14, 13, 'Statues'),
(15, 13, 'Plastic Plants'),
(16, 15, 'TAIYO Aini FASTRED'),
(17, 10, '30-Inch(30L*19W*22H)'),
(18, 10, 'Cat Cage'),
(19, 15, 'Raifest Cichlid Feed'),
(20, 16, 'Lozalo'),
(21, 5, '4feet'),
(23, 13, 'Fisherman'),
(24, 11, 'Internal Filters - 5w'),
(25, 11, 'Internal Filters - 6w');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `cpassword` varchar(255) NOT NULL,
  `gender` enum('Male','Female','Others') DEFAULT NULL,
  `phone` varchar(15) NOT NULL,
  `address` text,
  `pincode` varchar(10) DEFAULT NULL,
  `profile_image` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `role` varchar(50) DEFAULT 'user',
  `user_status` varchar(50) NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `cpassword`, `gender`, `phone`, `address`, `pincode`, `profile_image`, `created_at`, `role`, `user_status`) VALUES
(18, 'Athul BK', 'athulbk390@gmail.com', '$2y$10$WAVNI8rfVBN.xOSFlX.QruxGmYn6f4qC2PQ3LrGToqNpjATKSYhNy', '$2y$10$WAVNI8rfVBN.xOSFlX.QruxGmYn6f4qC2PQ3LrGToqNpjATKSYhNy', 'Male', '6345364665', 'swrfyvf6dr', '666867', 'wal1759301744a06e8ee31761888107bb747833.jpg', '2025-10-31 10:51:48', 'user', 'Offline'),
(17, 'Tripura ss', 'tripura04@gmail.com', '$2y$10$IDZzies5VogwpZY1TMzSjuPURwc1YM1asOC4supw1O2k6ygZML1lO', '$2y$10$ANf0pq3SdlfInNMPWbBxv.iEU.kpMeBmPCPbM1amBqe0favFWj5N2', 'Male', '7902901032', 'Thekkummoottil(h),\r\nPiravom P.O,\r\nErnakulam Dst.,\r\nPiravom,Karakkode,5cent', '686664', '417605315935301405e.jpg', '2025-10-15 18:03:13', 'user', 'Offline'),
(16, 'Tripura', 'tripura09@gmail.com', '$2y$10$7bV.8kUlvVx0oydwXPYBb.YOkxPjtiaqY/X9dk66Mdt2QpbjruuTe', '$2y$10$7bV.8kUlvVx0oydwXPYBb.YOkxPjtiaqY/X9dk66Mdt2QpbjruuTe', 'Male', '7902901032', 'Thekkummoottil(h),\r\nPiravom P.O,\r\nErnakulam Dst.,\r\nPiravom,Karakkode,5cent', '686664', '11760531316916653ab.jpg', '2025-10-15 17:58:36', 'user', 'Offline'),
(15, 'Samuel T Thomas', 'samueltthomas23@gmail.com', '$2y$10$..NEQWb/cJR6iNnHmCUfoezQNOadnXQU7l8RopaVfDYLtxd24WeFW', '$2y$10$BStJDPKubdB9a/i2vB2XdOw75R0sAk.rmo4UX3HwZUlKdvEM6k4OK', 'Male', '7902901032', 'Thekkummoottil(h),\r\nPiravom P.O,\r\nErnakulam Dst.,\r\nPiravom,Karakkode,5cent', '686664', 'wal1759301744a06e8ee3.jpg', '2025-10-01 12:25:44', 'user', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `user_orders`
--

DROP TABLE IF EXISTS `user_orders`;
CREATE TABLE IF NOT EXISTS `user_orders` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `pincode` varchar(10) DEFAULT NULL,
  `order_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('Pending','Paid','Failed') DEFAULT 'Pending',
  PRIMARY KEY (`order_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_orders`
--

INSERT INTO `user_orders` (`order_id`, `user_id`, `user_name`, `email`, `phone`, `address`, `pincode`, `order_date`, `total_amount`, `payment_status`) VALUES
(27, 18, 'Athul BK', 'athulbk390@gmail.com', '6345364665', 'swrfyvf6dr', '666867', '2025-10-31 05:29:57', 384.00, 'Pending'),
(26, 17, 'Tripura ss', 'tripura04@gmail.com', '7902901032', 'Thekkummoottil(h),\r\nPiravom P.O,\r\nErnakulam Dst.,\r\nPiravom,Karakkode,5cent', '686664', '2025-10-15 12:35:09', 192.00, 'Pending'),
(25, 15, 'Samuel T Thomas', 'samueltthomas23@gmail.com', '7902901032', 'Thekkummoottil(h),\r\nPiravom P.O,\r\nErnakulam Dst.,\r\nPiravom,Karakkode,5cent', '686664', '2025-10-01 07:04:52', 375.20, 'Paid'),
(24, 15, 'Samuel T Thomas', 'samueltthomas23@gmail.com', '7902901032', 'Thekkummoottil(h),\r\nPiravom P.O,\r\nErnakulam Dst.,\r\nPiravom,Karakkode,5cent', '686664', '2025-10-01 06:57:05', 392.00, 'Paid');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
