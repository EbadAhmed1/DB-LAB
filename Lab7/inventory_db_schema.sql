-- Database: inventory_management
-- Create database first: CREATE DATABASE inventory_management;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Table structure for products
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `category` (`category`),
  KEY `quantity` (`quantity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Insert sample data
INSERT INTO `products` (`name`, `category`, `price`, `quantity`) VALUES
('Laptop Dell XPS 13', 'Electronics', 85000.00, 5),
('iPhone 14 Pro', 'Electronics', 125000.00, 3),
('Office Chair', 'Furniture', 15000.00, 8),
('Desk Lamp', 'Furniture', 2500.00, 15),
('Wireless Mouse', 'Accessories', 1200.00, 25),
('USB-C Cable', 'Accessories', 500.00, 50),
('Coffee Maker', 'Appliances', 8500.00, 7),
('Water Bottle', 'Accessories', 800.00, 2),
('Notebook Set', 'Stationery', 350.00, 9);

COMMIT;