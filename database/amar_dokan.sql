-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 06:47 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `amar_dokan`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Groceries', '2026-11-27 16:55:30'),
(2, 'Electronics', '2026-11-27 16:55:30'),
(3, 'Fashion', '2026-11-27 16:55:30'),
(4, 'Home & Living', '2026-11-27 16:55:30'),
(5, 'Beauty', '2026-11-27 16:55:30'),
(6, 'Books', '2026-11-27 16:55:30');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_name` varchar(150) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(20) NOT NULL,
  `status` enum('Pending','Confirmed','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL DEFAULT 'COD'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `total_amount`, `address`, `phone`, `status`, `created_at`, `notes`, `payment_method`) VALUES
(5, 2, 'JP', 3694.80, 'mirpur', '01820349728', 'Cancelled', '2026-11-29 11:07:52', 'beside stadium', 'COD');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `product_name` varchar(200) DEFAULT NULL,
  `line_total` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `product_name`, `line_total`) VALUES
(1, 5, 23, 1, 954.00, 'Opna Womens Moisture-Wicking Short Sleeve Shirt', 954.00),
(2, 5, 22, 1, 1182.00, 'Womens Solid Short Sleeve Boat Neck Top', 1182.00),
(3, 5, 24, 1, 1558.80, 'Danvouy Womens Casual Cotton T-Shirt', 1558.80);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `stock`, `image`, `created_at`) VALUES
(1, 1, 'Fresh Organic Apples', 'Fresh and delicious apples.', 250.00, 50, 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?w=500', '2026-11-27 16:55:30'),
(2, 2, 'Wireless Headphones', 'Wireless headphones with excellent sound.', 1250.00, 20, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500', '2026-11-27 16:55:30'),
(3, 3, 'Casual T-Shirt', 'Comfortable everyday casual T-shirt.', 550.00, 30, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500', '2026-11-27 16:55:30'),
(4, 2, 'Smart Watch', 'Modern smartwatch for everyday use.', 2200.00, 15, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500', '2026-11-27 16:55:30'),
(5, 3, 'Fjallraven Foldsack No. 1 Backpack', 'Everyday backpack with a padded sleeve for laptops up to 15 inches.', 13194.00, 18, 'https://fakestoreapi.com/img/81fPKd-2AYL._AC_SL1500_t.png', '2026-11-29 07:32:08'),
(6, 3, 'Mens Casual Premium Slim Fit T-Shirt', 'Lightweight, soft Henley-style shirt with a comfortable slim fit.', 2676.00, 35, 'https://fakestoreapi.com/img/71-3HjGNDUL._AC_SY879._SX._UX._SY._UY_t.png', '2026-11-29 07:32:08'),
(7, 3, 'Mens Cotton Jacket', 'Versatile cotton jacket suitable for everyday wear and outdoor activities.', 6718.80, 12, 'https://fakestoreapi.com/img/71li-ujtlUL._AC_UX679_t.png', '2026-11-29 07:32:08'),
(8, 3, 'Mens Casual Slim Fit Shirt', 'Casual slim-fit shirt; check sizing details before ordering.', 1918.80, 22, 'https://fakestoreapi.com/img/71YXzeOuslL._AC_UY879_t.png', '2026-11-29 07:32:08'),
(9, 3, 'John Hardy Naga Gold and Silver Bracelet', 'Dragon-inspired bracelet from the Legends collection.', 83400.00, 4, 'https://fakestoreapi.com/img/71pWzhdJNwL._AC_UL640_QL65_ML3_t.png', '2026-11-29 07:32:08'),
(10, 3, 'Solid Gold Petite Micropave Ring', 'Elegant petite micropave-style ring for special occasions.', 20160.00, 6, 'https://fakestoreapi.com/img/61sbMiUnoGL._AC_UL640_QL65_ML3_t.png', '2026-11-29 07:32:08'),
(11, 3, 'White Gold Plated Princess Ring', 'Classic solitaire-style ring for engagements and celebrations.', 1198.80, 15, 'https://fakestoreapi.com/img/71YAIFU48IL._AC_UL640_QL65_ML3_t.png', '2026-11-29 07:32:08'),
(12, 3, 'Rose Gold Plated Double Flared Earrings', 'Rose-gold plated stainless-steel double-flared earrings.', 1318.80, 20, 'https://fakestoreapi.com/img/51UDEzMJVpL._AC_UL640_QL65_ML3_t.png', '2026-11-29 07:32:08'),
(13, 2, 'WD 2TB Elements Portable External Hard Drive', 'Portable 2TB storage drive with USB connectivity.', 7680.00, 10, 'https://fakestoreapi.com/img/61IBBVJvSDL._AC_SY879_t.png', '2026-11-29 07:32:08'),
(14, 2, 'SanDisk SSD PLUS 1TB Internal SSD', '1TB SATA SSD designed to improve boot and application loading times.', 13080.00, 8, 'https://fakestoreapi.com/img/61U7T1koQqL._AC_SX679_t.png', '2026-11-29 07:32:08'),
(15, 2, 'Silicon Power 256GB SATA SSD', '256GB SATA SSD with NAND flash and cache technology.', 13080.00, 14, 'https://fakestoreapi.com/img/71kWymZ+c+L._AC_SX679_t.png', '2026-11-29 07:32:08'),
(16, 2, 'WD 4TB Gaming Portable External Drive', 'Portable 4TB external drive for expanding game storage.', 13680.00, 7, 'https://fakestoreapi.com/img/61mtL65D4cL._AC_SX679_t.png', '2026-11-29 07:32:08'),
(17, 2, 'Acer SB220Q 21.5-Inch Full HD Monitor', 'Slim 21.5-inch Full HD IPS monitor with a 75Hz refresh rate.', 71880.00, 5, 'https://fakestoreapi.com/img/81QpkIctqPL._AC_SX679_t.png', '2026-11-29 07:32:08'),
(18, 2, 'Samsung 49-Inch Curved Gaming Monitor', '49-inch super-wide curved QLED gaming monitor with high refresh rate.', 119998.80, 3, 'https://fakestoreapi.com/img/81Zt42ioCgL._AC_SX679_t.png', '2026-11-29 07:32:08'),
(19, 3, 'Womens 3-in-1 Snowboard Winter Jacket', 'Warm multi-layer winter jacket with detachable liner and hood.', 6838.80, 9, 'https://fakestoreapi.com/img/51Y5NI-I5jL._AC_UX679_t.png', '2026-11-29 07:32:08'),
(20, 3, 'Womens Faux Leather Hooded Moto Jacket', 'Faux-leather moto jacket with hood and multiple pockets.', 3594.00, 11, 'https://fakestoreapi.com/img/81XH0e8fefL._AC_UY879_t.png', '2026-11-29 07:32:08'),
(21, 3, 'Womens Striped Rain Jacket', 'Lightweight hooded rain jacket with adjustable waist and pockets.', 4798.80, 16, 'https://fakestoreapi.com/img/71HblAHs5xL._AC_UY879_-2t.png', '2026-11-29 07:32:08'),
(22, 3, 'Womens Solid Short Sleeve Boat Neck Top', 'Soft stretch fabric top with a boat neckline and short sleeves.', 1182.00, 25, 'https://fakestoreapi.com/img/71z3kpMAYsL._AC_UY879_t.png', '2026-11-29 07:32:08'),
(23, 3, 'Opna Womens Moisture-Wicking Short Sleeve Shirt', 'Breathable lightweight shirt designed to wick away moisture.', 954.00, 28, 'https://fakestoreapi.com/img/51eg55uWmdL._AC_UX679_t.png', '2026-11-29 07:32:08'),
(24, 3, 'Danvouy Womens Casual Cotton T-Shirt', 'Casual cotton-blend V-neck T-shirt for everyday wear.', 1558.80, 30, 'https://fakestoreapi.com/img/61pHAEJ4NML._AC_UX679_t.png', '2026-11-29 07:32:08'),
(25, 2, 'iPhone 5s', 'The iPhone 5s is a classic smartphone known for its compact design and advanced features during its release. While it\'s an older model, it still provides a reliable user experience.', 23998.80, 25, 'https://cdn.dummyjson.com/product-images/smartphones/iphone-5s/thumbnail.webp', '2026-11-29 18:04:03'),
(26, 2, 'iPhone 6', 'The iPhone 6 is a stylish and capable smartphone with a larger display and improved performance. It introduced new features and design elements, making it a popular choice in its time.', 35998.80, 60, 'https://cdn.dummyjson.com/product-images/smartphones/iphone-6/thumbnail.webp', '2026-11-29 18:04:03'),
(27, 2, 'iPhone 13 Pro', 'The iPhone 13 Pro is a cutting-edge smartphone with a powerful camera system, high-performance chip, and stunning display. It offers advanced features for users who demand top-notch technology.', 131998.80, 56, 'https://cdn.dummyjson.com/product-images/smartphones/iphone-13-pro/thumbnail.webp', '2026-11-29 18:04:03'),
(28, 2, 'iPhone X', 'The iPhone X is a flagship smartphone featuring a bezel-less OLED display, facial recognition technology (Face ID), and impressive performance. It represents a milestone in iPhone design and innovation.', 107998.80, 37, 'https://cdn.dummyjson.com/product-images/smartphones/iphone-x/thumbnail.webp', '2026-11-29 18:04:03'),
(29, 2, 'Oppo A57', 'The Oppo A57 is a mid-range smartphone known for its sleek design and capable features. It offers a balance of performance and affordability, making it a popular choice.', 29998.80, 19, 'https://cdn.dummyjson.com/product-images/smartphones/oppo-a57/thumbnail.webp', '2026-11-29 18:04:03'),
(30, 2, 'Oppo F19 Pro Plus', 'The Oppo F19 Pro Plus is a feature-rich smartphone with a focus on camera capabilities. It boasts advanced photography features and a powerful performance for a premium user experience.', 47998.80, 78, 'https://cdn.dummyjson.com/product-images/smartphones/oppo-f19-pro-plus/thumbnail.webp', '2026-11-29 18:04:03'),
(31, 2, 'Oppo K1', 'The Oppo K1 series offers a range of smartphones with various features and specifications. Known for their stylish design and reliable performance, the Oppo K1 series caters to diverse user preferences.', 35998.80, 55, 'https://cdn.dummyjson.com/product-images/smartphones/oppo-k1/thumbnail.webp', '2026-11-29 18:04:03'),
(32, 2, 'Realme C35', 'The Realme C35 is a budget-friendly smartphone with a focus on providing essential features for everyday use. It offers a reliable performance and user-friendly experience.', 17998.80, 48, 'https://cdn.dummyjson.com/product-images/smartphones/realme-c35/thumbnail.webp', '2026-11-29 18:04:03'),
(33, 2, 'Realme X', 'The Realme X is a mid-range smartphone known for its sleek design and impressive display. It offers a good balance of performance and camera capabilities for users seeking a quality device.', 35998.80, 12, 'https://cdn.dummyjson.com/product-images/smartphones/realme-x/thumbnail.webp', '2026-11-29 18:04:03'),
(34, 2, 'Realme XT', 'The Realme XT is a feature-rich smartphone with a focus on camera technology. It comes equipped with advanced camera sensors, delivering high-quality photos and videos for photography enthusiasts.', 41998.80, 80, 'https://cdn.dummyjson.com/product-images/smartphones/realme-xt/thumbnail.webp', '2026-11-29 18:04:03'),
(35, 2, 'Samsung Galaxy S7', 'The Samsung Galaxy S7 is a flagship smartphone known for its sleek design and advanced features. It features a high-resolution display, powerful camera, and robust performance.', 35998.80, 67, 'https://cdn.dummyjson.com/product-images/smartphones/samsung-galaxy-s7/thumbnail.webp', '2026-11-29 18:04:03'),
(36, 2, 'Samsung Galaxy S8', 'The Samsung Galaxy S8 is a premium smartphone with an Infinity Display, offering a stunning visual experience. It boasts advanced camera capabilities and cutting-edge technology.', 59998.80, 0, 'https://cdn.dummyjson.com/product-images/smartphones/samsung-galaxy-s8/thumbnail.webp', '2026-11-29 18:04:03'),
(37, 2, 'Samsung Galaxy S10', 'The Samsung Galaxy S10 is a flagship device featuring a dynamic AMOLED display, versatile camera system, and powerful performance. It represents innovation and excellence in smartphone technology.', 83998.80, 19, 'https://cdn.dummyjson.com/product-images/smartphones/samsung-galaxy-s10/thumbnail.webp', '2026-11-29 18:04:03'),
(38, 2, 'Vivo S1', 'The Vivo S1 is a stylish and mid-range smartphone offering a blend of design and performance. It features a vibrant display, capable camera system, and reliable functionality.', 29998.80, 50, 'https://cdn.dummyjson.com/product-images/smartphones/vivo-s1/thumbnail.webp', '2026-11-29 18:04:03'),
(39, 2, 'Vivo V9', 'The Vivo V9 is a smartphone known for its sleek design and emphasis on capturing high-quality selfies. It features a notch display, dual-camera setup, and a modern design.', 35998.80, 82, 'https://cdn.dummyjson.com/product-images/smartphones/vivo-v9/thumbnail.webp', '2026-11-29 18:04:03'),
(40, 2, 'Vivo X21', 'The Vivo X21 is a premium smartphone with a focus on cutting-edge technology. It features an in-display fingerprint sensor, a high-resolution display, and advanced camera capabilities.', 59998.80, 7, 'https://cdn.dummyjson.com/product-images/smartphones/vivo-x21/thumbnail.webp', '2026-11-29 18:04:03'),
(41, 5, 'Essence Mascara Lash Princess', 'The Essence Mascara Lash Princess is a popular mascara known for its volumizing and lengthening effects. Achieve dramatic lashes with this long-lasting and cruelty-free formula.', 1198.80, 99, 'https://cdn.dummyjson.com/product-images/beauty/essence-mascara-lash-princess/thumbnail.webp', '2026-11-29 18:04:03'),
(42, 5, 'Eyeshadow Palette with Mirror', 'The Eyeshadow Palette with Mirror offers a versatile range of eyeshadow shades for creating stunning eye looks. With a built-in mirror, it\'s convenient for on-the-go makeup application.', 2398.80, 34, 'https://cdn.dummyjson.com/product-images/beauty/eyeshadow-palette-with-mirror/thumbnail.webp', '2026-11-29 18:04:03'),
(43, 5, 'Powder Canister', 'The Powder Canister is a finely milled setting powder designed to set makeup and control shine. With a lightweight and translucent formula, it provides a smooth and matte finish.', 1798.80, 89, 'https://cdn.dummyjson.com/product-images/beauty/powder-canister/thumbnail.webp', '2026-11-29 18:04:03'),
(44, 5, 'Red Lipstick', 'The Red Lipstick is a classic and bold choice for adding a pop of color to your lips. With a creamy and pigmented formula, it provides a vibrant and long-lasting finish.', 1558.80, 91, 'https://cdn.dummyjson.com/product-images/beauty/red-lipstick/thumbnail.webp', '2026-11-29 18:04:03'),
(45, 5, 'Red Nail Polish', 'The Red Nail Polish offers a rich and glossy red hue for vibrant and polished nails. With a quick-drying formula, it provides a salon-quality finish at home.', 1078.80, 79, 'https://cdn.dummyjson.com/product-images/beauty/red-nail-polish/thumbnail.webp', '2026-11-29 18:04:03'),
(46, 2, 'Apple MacBook Pro 14 Inch Space Grey', 'The MacBook Pro 14 Inch in Space Grey is a powerful and sleek laptop, featuring Apple\'s M1 Pro chip for exceptional performance and a stunning Retina display.', 239998.80, 24, 'https://cdn.dummyjson.com/product-images/laptops/apple-macbook-pro-14-inch-space-grey/thumbnail.webp', '2026-11-29 18:04:03'),
(47, 2, 'Asus Zenbook Pro Dual Screen Laptop', 'The Asus Zenbook Pro Dual Screen Laptop is a high-performance device with dual screens, providing productivity and versatility for creative professionals.', 215998.80, 45, 'https://cdn.dummyjson.com/product-images/laptops/asus-zenbook-pro-dual-screen-laptop/thumbnail.webp', '2026-11-29 18:04:03'),
(48, 2, 'Huawei Matebook X Pro', 'The Huawei Matebook X Pro is a slim and stylish laptop with a high-resolution touchscreen display, offering a premium experience for users on the go.', 167998.80, 75, 'https://cdn.dummyjson.com/product-images/laptops/huawei-matebook-x-pro/thumbnail.webp', '2026-11-29 18:04:03'),
(49, 2, 'Lenovo Yoga 920', 'The Lenovo Yoga 920 is a 2-in-1 convertible laptop with a flexible hinge, allowing you to use it as a laptop or tablet, offering versatility and portability.', 131998.80, 40, 'https://cdn.dummyjson.com/product-images/laptops/lenovo-yoga-920/thumbnail.webp', '2026-11-29 18:04:03'),
(50, 2, 'New DELL XPS 13 9300 Laptop', 'The New DELL XPS 13 9300 Laptop is a compact and powerful device, featuring a virtually borderless InfinityEdge display and high-end performance for various tasks.', 179998.80, 74, 'https://cdn.dummyjson.com/product-images/laptops/new-dell-xps-13-9300-laptop/thumbnail.webp', '2026-11-29 18:04:03'),
(51, 4, 'Annibale Colombo Bed', 'The Annibale Colombo Bed is a luxurious and elegant bed frame, crafted with high-quality materials for a comfortable and stylish bedroom.', 227998.80, 88, 'https://cdn.dummyjson.com/product-images/furniture/annibale-colombo-bed/thumbnail.webp', '2026-11-29 18:04:03'),
(52, 4, 'Annibale Colombo Sofa', 'The Annibale Colombo Sofa is a sophisticated and comfortable seating option, featuring exquisite design and premium upholstery for your living room.', 299998.80, 60, 'https://cdn.dummyjson.com/product-images/furniture/annibale-colombo-sofa/thumbnail.webp', '2026-11-29 18:04:03'),
(53, 4, 'Bedside Table African Cherry', 'The Bedside Table in African Cherry is a stylish and functional addition to your bedroom, providing convenient storage space and a touch of elegance.', 35998.80, 64, 'https://cdn.dummyjson.com/product-images/furniture/bedside-table-african-cherry/thumbnail.webp', '2026-11-29 18:04:03'),
(54, 4, 'Knoll Saarinen Executive Conference Chair', 'The Knoll Saarinen Executive Conference Chair is a modern and ergonomic chair, perfect for your office or conference room with its timeless design.', 59998.80, 26, 'https://cdn.dummyjson.com/product-images/furniture/knoll-saarinen-executive-conference-chair/thumbnail.webp', '2026-11-29 18:04:03'),
(55, 4, 'Wooden Bathroom Sink With Mirror', 'The Wooden Bathroom Sink with Mirror is a unique and stylish addition to your bathroom, featuring a wooden sink countertop and a matching mirror.', 95998.80, 7, 'https://cdn.dummyjson.com/product-images/furniture/wooden-bathroom-sink-with-mirror/thumbnail.webp', '2026-11-29 18:04:03'),
(56, 4, 'Decoration Swing', 'The Decoration Swing is a charming addition to your home decor. Crafted with intricate details, it adds a touch of elegance and whimsy to any room.', 7198.80, 47, 'https://cdn.dummyjson.com/product-images/home-decoration/decoration-swing/thumbnail.webp', '2026-11-29 18:04:03'),
(57, 4, 'Family Tree Photo Frame', 'The Family Tree Photo Frame is a sentimental and stylish way to display your cherished family memories. With multiple photo slots, it tells the story of your loved ones.', 3598.80, 77, 'https://cdn.dummyjson.com/product-images/home-decoration/family-tree-photo-frame/thumbnail.webp', '2026-11-29 18:04:03'),
(58, 4, 'House Showpiece Plant', 'The House Showpiece Plant is an artificial plant that brings a touch of nature to your home without the need for maintenance. It adds greenery and style to any space.', 4798.80, 28, 'https://cdn.dummyjson.com/product-images/home-decoration/house-showpiece-plant/thumbnail.webp', '2026-11-29 18:04:03'),
(59, 4, 'Plant Pot', 'The Plant Pot is a stylish container for your favorite plants. With a sleek design, it complements your indoor or outdoor garden, adding a modern touch to your plant display.', 1798.80, 59, 'https://cdn.dummyjson.com/product-images/home-decoration/plant-pot/thumbnail.webp', '2026-11-29 18:04:03'),
(60, 4, 'Table Lamp', 'The Table Lamp is a functional and decorative lighting solution for your living space. With a modern design, it provides both ambient and task lighting, enhancing the atmosphere.', 5998.80, 9, 'https://cdn.dummyjson.com/product-images/home-decoration/table-lamp/thumbnail.webp', '2026-11-29 18:04:03'),
(61, 1, 'Apple', 'Fresh and crisp apples, perfect for snacking or incorporating into various recipes.', 238.80, 8, 'https://cdn.dummyjson.com/product-images/groceries/apple/thumbnail.webp', '2026-11-29 18:04:03'),
(62, 1, 'Beef Steak', 'High-quality beef steak, great for grilling or cooking to your preferred level of doneness.', 1558.80, 86, 'https://cdn.dummyjson.com/product-images/groceries/beef-steak/thumbnail.webp', '2026-11-29 18:04:03'),
(63, 1, 'Cat Food', 'Nutritious cat food formulated to meet the dietary needs of your feline friend.', 1078.80, 46, 'https://cdn.dummyjson.com/product-images/groceries/cat-food/thumbnail.webp', '2026-11-29 18:04:03'),
(64, 1, 'Chicken Meat', 'Fresh and tender chicken meat, suitable for various culinary preparations.', 1198.80, 97, 'https://cdn.dummyjson.com/product-images/groceries/chicken-meat/thumbnail.webp', '2026-11-29 18:04:03'),
(65, 1, 'Cooking Oil', 'Versatile cooking oil suitable for frying, sautéing, and various culinary applications.', 598.80, 10, 'https://cdn.dummyjson.com/product-images/groceries/cooking-oil/thumbnail.webp', '2026-11-29 18:04:03'),
(66, 1, 'Cucumber', 'Crisp and hydrating cucumbers, ideal for salads, snacks, or as a refreshing side.', 178.80, 84, 'https://cdn.dummyjson.com/product-images/groceries/cucumber/thumbnail.webp', '2026-11-29 18:04:03'),
(67, 1, 'Dog Food', 'Specially formulated dog food designed to provide essential nutrients for your canine companion.', 1318.80, 71, 'https://cdn.dummyjson.com/product-images/groceries/dog-food/thumbnail.webp', '2026-11-29 18:04:03'),
(68, 1, 'Eggs', 'Fresh eggs, a versatile ingredient for baking, cooking, or breakfast.', 358.80, 9, 'https://cdn.dummyjson.com/product-images/groceries/eggs/thumbnail.webp', '2026-11-29 18:04:03'),
(69, 1, 'Fish Steak', 'Quality fish steak, suitable for grilling, baking, or pan-searing.', 1798.80, 74, 'https://cdn.dummyjson.com/product-images/groceries/fish-steak/thumbnail.webp', '2026-11-29 18:04:03'),
(70, 1, 'Green Bell Pepper', 'Fresh and vibrant green bell pepper, perfect for adding color and flavor to your dishes.', 154.80, 33, 'https://cdn.dummyjson.com/product-images/groceries/green-bell-pepper/thumbnail.webp', '2026-11-29 18:04:03'),
(71, 1, 'Green Chili Pepper', 'Spicy green chili pepper, ideal for adding heat to your favorite recipes.', 118.80, 3, 'https://cdn.dummyjson.com/product-images/groceries/green-chili-pepper/thumbnail.webp', '2026-11-29 18:04:03'),
(72, 1, 'Honey Jar', 'Pure and natural honey in a convenient jar, perfect for sweetening beverages or drizzling over food.', 838.80, 34, 'https://cdn.dummyjson.com/product-images/groceries/honey-jar/thumbnail.webp', '2026-11-29 18:04:03'),
(73, 1, 'Ice Cream', 'Creamy and delicious ice cream, available in various flavors for a delightful treat.', 658.80, 27, 'https://cdn.dummyjson.com/product-images/groceries/ice-cream/thumbnail.webp', '2026-11-29 18:04:03'),
(74, 1, 'Juice', 'Refreshing fruit juice, packed with vitamins and great for staying hydrated.', 478.80, 50, 'https://cdn.dummyjson.com/product-images/groceries/juice/thumbnail.webp', '2026-11-29 18:04:03'),
(75, 1, 'Kiwi', 'Nutrient-rich kiwi, perfect for snacking or adding a tropical twist to your dishes.', 298.80, 99, 'https://cdn.dummyjson.com/product-images/groceries/kiwi/thumbnail.webp', '2026-11-29 18:04:03'),
(76, 1, 'Lemon', 'Zesty and tangy lemons, versatile for cooking, baking, or making refreshing beverages.', 94.80, 31, 'https://cdn.dummyjson.com/product-images/groceries/lemon/thumbnail.webp', '2026-11-29 18:04:03'),
(77, 1, 'Milk', 'Fresh and nutritious milk, a staple for various recipes and daily consumption.', 418.80, 27, 'https://cdn.dummyjson.com/product-images/groceries/milk/thumbnail.webp', '2026-11-29 18:04:03'),
(78, 1, 'Mulberry', 'Sweet and juicy mulberries, perfect for snacking or adding to desserts and cereals.', 598.80, 99, 'https://cdn.dummyjson.com/product-images/groceries/mulberry/thumbnail.webp', '2026-11-29 18:04:03'),
(79, 1, 'Nescafe Coffee', 'Quality coffee from Nescafe, available in various blends for a rich and satisfying cup.', 958.80, 57, 'https://cdn.dummyjson.com/product-images/groceries/nescafe-coffee/thumbnail.webp', '2026-11-29 18:04:03'),
(80, 1, 'Potatoes', 'Versatile and starchy potatoes, great for roasting, mashing, or as a side dish.', 274.80, 13, 'https://cdn.dummyjson.com/product-images/groceries/potatoes/thumbnail.webp', '2026-11-29 18:04:03'),
(81, 1, 'Protein Powder', 'Nutrient-packed protein powder, ideal for supplementing your diet with essential proteins.', 2398.80, 80, 'https://cdn.dummyjson.com/product-images/groceries/protein-powder/thumbnail.webp', '2026-11-29 18:04:03'),
(82, 1, 'Red Onions', 'Flavorful and aromatic red onions, perfect for adding depth to your savory dishes.', 238.80, 82, 'https://cdn.dummyjson.com/product-images/groceries/red-onions/thumbnail.webp', '2026-11-29 18:04:03'),
(83, 1, 'Rice', 'High-quality rice, a staple for various cuisines and a versatile base for many dishes.', 718.80, 59, 'https://cdn.dummyjson.com/product-images/groceries/rice/thumbnail.webp', '2026-11-29 18:04:03'),
(84, 1, 'Soft Drinks', 'Assorted soft drinks in various flavors, perfect for refreshing beverages.', 238.80, 53, 'https://cdn.dummyjson.com/product-images/groceries/soft-drinks/thumbnail.webp', '2026-11-29 18:04:03'),
(85, 1, 'Strawberry', 'Sweet and succulent strawberries, great for snacking, desserts, or blending into smoothies.', 478.80, 46, 'https://cdn.dummyjson.com/product-images/groceries/strawberry/thumbnail.webp', '2026-11-29 18:04:03'),
(86, 1, 'Tissue Paper Box', 'Convenient tissue paper box for everyday use, providing soft and absorbent tissues.', 298.80, 86, 'https://cdn.dummyjson.com/product-images/groceries/tissue-paper-box/thumbnail.webp', '2026-11-29 18:04:03'),
(87, 1, 'Water', 'Pure and refreshing bottled water, essential for staying hydrated throughout the day.', 118.80, 53, 'https://cdn.dummyjson.com/product-images/groceries/water/thumbnail.webp', '2026-11-29 18:04:03'),
(88, 3, 'Blue & Black Check Shirt', 'The Blue & Black Check Shirt is a stylish and comfortable men\'s shirt featuring a classic check pattern. Made from high-quality fabric, it\'s suitable for both casual and semi-formal occasions.', 3598.80, 38, 'https://cdn.dummyjson.com/product-images/mens-shirts/blue-&-black-check-shirt/thumbnail.webp', '2026-11-29 18:04:03'),
(89, 3, 'Gigabyte Aorus Men Tshirt', 'The Gigabyte Aorus Men Tshirt is a cool and casual shirt for gaming enthusiasts. With the Aorus logo and sleek design, it\'s perfect for expressing your gaming style.', 2998.80, 90, 'https://cdn.dummyjson.com/product-images/mens-shirts/gigabyte-aorus-men-tshirt/thumbnail.webp', '2026-11-29 18:04:03'),
(90, 3, 'Man Plaid Shirt', 'The Man Plaid Shirt is a timeless and versatile men\'s shirt with a classic plaid pattern. Its comfortable fit and casual style make it a wardrobe essential for various occasions.', 4198.80, 82, 'https://cdn.dummyjson.com/product-images/mens-shirts/man-plaid-shirt/thumbnail.webp', '2026-11-29 18:04:03'),
(91, 3, 'Man Short Sleeve Shirt', 'The Man Short Sleeve Shirt is a breezy and stylish option for warm days. With a comfortable fit and short sleeves, it\'s perfect for a laid-back yet polished look.', 2398.80, 2, 'https://cdn.dummyjson.com/product-images/mens-shirts/man-short-sleeve-shirt/thumbnail.webp', '2026-11-29 18:04:03'),
(92, 3, 'Men Check Shirt', 'The Men Check Shirt is a classic and versatile shirt featuring a stylish check pattern. Suitable for various occasions, it adds a smart and polished touch to your wardrobe.', 3358.80, 95, 'https://cdn.dummyjson.com/product-images/mens-shirts/men-check-shirt/thumbnail.webp', '2026-11-29 18:04:03'),
(93, 3, 'Black Women\'s Gown', 'The Black Women\'s Gown is an elegant and timeless evening gown. With a sleek black design, it\'s perfect for formal events and special occasions, exuding sophistication and style.', 15598.80, 25, 'https://cdn.dummyjson.com/product-images/womens-dresses/black-women\'s-gown/thumbnail.webp', '2026-11-29 18:04:03'),
(94, 3, 'Corset Leather With Skirt', 'The Corset Leather With Skirt is a bold and edgy ensemble that combines a stylish corset with a matching skirt. Ideal for fashion-forward individuals, it makes a statement at any event.', 10798.80, 30, 'https://cdn.dummyjson.com/product-images/womens-dresses/corset-leather-with-skirt/thumbnail.webp', '2026-11-29 18:04:03'),
(95, 3, 'Corset With Black Skirt', 'The Corset With Black Skirt is a chic and versatile outfit that pairs a fashionable corset with a classic black skirt. It offers a trendy and coordinated look for various occasions.', 9598.80, 33, 'https://cdn.dummyjson.com/product-images/womens-dresses/corset-with-black-skirt/thumbnail.webp', '2026-11-29 18:04:03'),
(96, 3, 'Dress Pea', 'The Dress Pea is a stylish and comfortable dress with a pea pattern. Perfect for casual outings, it adds a playful and fun element to your wardrobe, making it a great choice for day-to-day wear.', 5998.80, 6, 'https://cdn.dummyjson.com/product-images/womens-dresses/dress-pea/thumbnail.webp', '2026-11-29 18:04:03'),
(97, 3, 'Marni Red & Black Suit', 'The Marni Red & Black Suit is a sophisticated and fashion-forward suit ensemble. With a combination of red and black tones, it showcases a modern design for a bold and confident look.', 21598.80, 62, 'https://cdn.dummyjson.com/product-images/womens-dresses/marni-red-&-black-suit/thumbnail.webp', '2026-11-29 18:04:03'),
(98, 3, 'Brown Leather Belt Watch', 'The Brown Leather Belt Watch is a stylish timepiece with a classic design. Featuring a genuine leather strap and a sleek dial, it adds a touch of sophistication to your look.', 10798.80, 32, 'https://cdn.dummyjson.com/product-images/mens-watches/brown-leather-belt-watch/thumbnail.webp', '2026-11-29 18:04:03'),
(99, 3, 'Longines Master Collection', 'The Longines Master Collection is an elegant and refined watch known for its precision and craftsmanship. With a timeless design, it\'s a symbol of luxury and sophistication.', 179998.80, 100, 'https://cdn.dummyjson.com/product-images/mens-watches/longines-master-collection/thumbnail.webp', '2026-11-29 18:04:03'),
(100, 3, 'Rolex Cellini Date Black Dial', 'The Rolex Cellini Date with Black Dial is a classic and prestigious watch. With a black dial and date complication, it exudes sophistication and is a symbol of Rolex\'s heritage.', 1079998.80, 40, 'https://cdn.dummyjson.com/product-images/mens-watches/rolex-cellini-date-black-dial/thumbnail.webp', '2026-11-29 18:04:03'),
(101, 3, 'Rolex Cellini Moonphase', 'The Rolex Cellini Moonphase is a masterpiece of horology, featuring a moon phase complication and exquisite design. It reflects Rolex\'s commitment to precision and elegance.', 1559998.80, 36, 'https://cdn.dummyjson.com/product-images/mens-watches/rolex-cellini-moonphase/thumbnail.webp', '2026-11-29 18:04:03'),
(102, 3, 'Rolex Datejust', 'The Rolex Datejust is an iconic and versatile timepiece with a date window. Known for its timeless design and reliability, it\'s a symbol of Rolex\'s watchmaking excellence.', 1319998.80, 86, 'https://cdn.dummyjson.com/product-images/mens-watches/rolex-datejust/thumbnail.webp', '2026-11-29 18:04:03'),
(103, 3, 'Rolex Submariner Watch', 'The Rolex Submariner is a legendary dive watch with a rich history. Known for its durability and water resistance, it\'s a symbol of adventure and exploration.', 1679998.80, 55, 'https://cdn.dummyjson.com/product-images/mens-watches/rolex-submariner-watch/thumbnail.webp', '2026-11-29 18:04:03'),
(104, 5, 'Calvin Klein CK One', 'CK One by Calvin Klein is a classic unisex fragrance, known for its fresh and clean scent. It\'s a versatile fragrance suitable for everyday wear.', 5998.80, 29, 'https://cdn.dummyjson.com/product-images/fragrances/calvin-klein-ck-one/thumbnail.webp', '2026-11-29 18:04:03'),
(105, 5, 'Chanel Coco Noir Eau De', 'Coco Noir by Chanel is an elegant and mysterious fragrance, featuring notes of grapefruit, rose, and sandalwood. Perfect for evening occasions.', 15598.80, 58, 'https://cdn.dummyjson.com/product-images/fragrances/chanel-coco-noir-eau-de/thumbnail.webp', '2026-11-29 18:04:03'),
(106, 5, 'Dior J\'adore', 'J\'adore by Dior is a luxurious and floral fragrance, known for its blend of ylang-ylang, rose, and jasmine. It embodies femininity and sophistication.', 10798.80, 98, 'https://cdn.dummyjson.com/product-images/fragrances/dior-j\'adore/thumbnail.webp', '2026-11-29 18:04:03'),
(107, 5, 'Dolce Shine Eau de', 'Dolce Shine by Dolce & Gabbana is a vibrant and fruity fragrance, featuring notes of mango, jasmine, and blonde woods. It\'s a joyful and youthful scent.', 8398.80, 4, 'https://cdn.dummyjson.com/product-images/fragrances/dolce-shine-eau-de/thumbnail.webp', '2026-11-29 18:04:03'),
(108, 5, 'Gucci Bloom Eau de', 'Gucci Bloom by Gucci is a floral and captivating fragrance, with notes of tuberose, jasmine, and Rangoon creeper. It\'s a modern and romantic scent.', 9598.80, 91, 'https://cdn.dummyjson.com/product-images/fragrances/gucci-bloom-eau-de/thumbnail.webp', '2026-11-29 18:04:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`) VALUES
(1, 'Jakaria', 'jp.jakariaparvezz@gmail.com', '01600128593', '$2y$10$ugsz0Mt/.G/162PlZCNl9u4oGlilPYK5fhIlPikii1fa..zW1wm2W', 'admin', '2026-11-28 05:31:27'),
(2, 'JP', 'jp@gmail.com', '01820349728', '$2y$10$y7prMYJquCXCjMODQJUC8uVtoITJjOFDHVW9Wwio5Fv7pi7SL5SbS', 'customer', '2026-11-29 10:32:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
