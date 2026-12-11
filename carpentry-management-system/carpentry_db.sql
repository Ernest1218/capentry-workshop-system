-- ========================================================
-- Database Schema for CARPENTRY WORKSHOP
-- Database Name: carpentry_db
-- ========================================================

CREATE DATABASE IF NOT EXISTS `carpentry_db`;
USE `carpentry_db`;

-- --------------------------------------------------------
-- Table structure for `users` (System Authentication)
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `role` VARCHAR(50) DEFAULT 'Admin',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `role`) VALUES
(1, 'admin', 'admin123', 'Workshop Administrator', 'Admin');

-- --------------------------------------------------------
-- Table structure for `customers`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `customers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `phone` VARCHAR(25) NOT NULL,
  `address` VARCHAR(255) DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `customers` (`id`, `full_name`, `email`, `phone`, `address`, `notes`) VALUES
(1, 'Sarah Jenkins', 'sarah.j@example.com', '024-555-0192', '742 Evergreen Terrace, Accra', 'Prefers Dark Walnut finish'),
(2, 'Robert Vance', 'rvance@vancerefrig.com', '020-555-0144', '100 Industrial Parkway, Kumasi', 'Custom executive mahogany desk'),
(3, 'Elena Rostova', 'elena@designstudio.com', '027-555-0188', '450 Craft Ave, Suite 4, Takoradi', 'Oak kitchen cabinets');

-- --------------------------------------------------------
-- Table structure for `staff`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `staff` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `role` VARCHAR(50) NOT NULL,
  `phone` VARCHAR(25) NOT NULL,
  `hourly_rate` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `hire_date` DATE DEFAULT NULL,
  `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `staff` (`id`, `name`, `role`, `phone`, `hourly_rate`, `status`) VALUES
(1, 'David Miller', 'Master Carpenter', '024-555-1001', 45.00, 'Active'),
(2, 'Alex Thompson', 'Cabinet Maker', '020-555-1002', 38.00, 'Active'),
(3, 'James Carter', 'Wood Finisher', '027-555-1003', 32.00, 'Active');

-- --------------------------------------------------------
-- Table structure for `projects`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `projects` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `customer_id` INT NOT NULL,
  `job_title` VARCHAR(150) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `assigned_staff_id` INT DEFAULT NULL,
  `status` ENUM('Pending', 'In Progress', 'Completed', 'Cancelled') DEFAULT 'Pending',
  `estimated_cost` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `start_date` DATE DEFAULT NULL,
  `completion_date` DATE DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`assigned_staff_id`) REFERENCES `staff`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `projects` (`id`, `customer_id`, `job_title`, `description`, `assigned_staff_id`, `status`, `estimated_cost`, `start_date`) VALUES
(1, 1, 'Custom Oak Bookshelf', '6-tier built-in wall bookshelf with natural varnish', 1, 'In Progress', 1850.00, '2026-07-01'),
(2, 2, 'Mahogany Executive Desk', 'L-shaped desk with brass drawer handles', 2, 'In Progress', 3200.00, '2026-07-10'),
(3, 3, 'Custom Kitchen Cabinets Set', '24 upper and lower shaker cabinet units', 1, 'Pending', 6500.00, '2026-07-20');

-- --------------------------------------------------------
-- Table structure for `materials`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `materials` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `category` VARCHAR(50) NOT NULL,
  `quantity` INT NOT NULL DEFAULT 0,
  `unit` VARCHAR(20) NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `reorder_level` INT NOT NULL DEFAULT 10,
  `location` VARCHAR(50) DEFAULT 'Main Warehouse',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `materials` (`id`, `name`, `category`, `quantity`, `unit`, `unit_price`, `reorder_level`) VALUES
(1, 'Red Oak Board 2x6x8', 'Lumber', 45, 'boards', 28.50, 15),
(2, 'Mahogany Hardwood Plank 1x8', 'Lumber', 8, 'boards', 64.00, 10),
(3, 'Wood Glue Titebond III 16oz', 'Finishes', 24, 'bottles', 11.25, 5);

-- --------------------------------------------------------
-- Table structure for `invoices`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `invoices` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `invoice_number` VARCHAR(50) NOT NULL UNIQUE,
  `project_id` INT NOT NULL,
  `customer_id` INT NOT NULL,
  `total_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `paid_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('Unpaid', 'Partially Paid', 'Paid') DEFAULT 'Unpaid',
  `issue_date` DATE NOT NULL,
  `due_date` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`project_id`) REFERENCES `projects`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `invoices` (`id`, `invoice_number`, `project_id`, `customer_id`, `total_amount`, `paid_amount`, `status`, `issue_date`, `due_date`) VALUES
(1, 'INV-2026-101', 1, 1, 1850.00, 925.00, 'Partially Paid', '2026-07-01', '2026-07-31'),
(2, 'INV-2026-102', 2, 2, 3200.00, 0.00, 'Unpaid', '2026-07-10', '2026-08-10');
