-- Create users table
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create customers table
CREATE TABLE IF NOT EXISTS `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(255) NOT NULL,
  `mobile_number` varchar(20) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mobile_number` (`mobile_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create customer_materials table
CREATE TABLE IF NOT EXISTS `customer_materials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) NOT NULL,
  `material_name` varchar(255) NOT NULL,
  `rate` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `date` date NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  KEY `date` (`date`),
  CONSTRAINT `customer_materials_customer_id_fk` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create transactions table
CREATE TABLE IF NOT EXISTS `transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) NOT NULL,
  `vehicle_id` int(11) DEFAULT NULL,
  `type` enum('credit','debit') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT 'cash',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  KEY `vehicle_id` (`vehicle_id`),
  KEY `type` (`type`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `transactions_customer_id_fk` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transactions_vehicle_id_fk` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add customer_id column to vehicles table if it doesn't exist
ALTER TABLE `vehicles` ADD COLUMN IF NOT EXISTS `customer_id` int(11) DEFAULT NULL AFTER `id`;
ALTER TABLE `vehicles` ADD CONSTRAINT `vehicles_customer_id_fk` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL;

-- Insert default admin user
INSERT INTO `users` (`name`, `email`, `password`, `role`, `status`) VALUES
('Admin User', 'admin@perfectauto.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

-- Insert some sample customers
INSERT INTO `customers` (`customer_name`, `mobile_number`, `email`, `address`, `status`) VALUES
('John Doe', '9876543210', 'john.doe@email.com', '123 Main Street, City', 'active'),
('Jane Smith', '9876543211', 'jane.smith@email.com', '456 Oak Avenue, Town', 'active'),
('Mike Johnson', '9876543212', 'mike.johnson@email.com', '789 Pine Road, Village', 'active'),
('Sarah Wilson', '9876543213', 'sarah.wilson@email.com', '321 Elm Street, Borough', 'active'),
('David Brown', '9876543214', 'david.brown@email.com', '654 Maple Drive, District', 'active');

-- Insert some sample transactions
INSERT INTO `transactions` (`customer_id`, `vehicle_id`, `type`, `amount`, `description`, `payment_method`) VALUES
(1, NULL, 'credit', 500.00, 'Initial payment', 'cash'),
(1, NULL, 'debit', 200.00, 'Car wash service', 'service'),
(2, NULL, 'credit', 300.00, 'Payment received', 'cash'),
(2, NULL, 'debit', 150.00, 'Oil change service', 'service'),
(3, NULL, 'credit', 750.00, 'Advance payment', 'cash'),
(3, NULL, 'debit', 400.00, 'Full service package', 'service'),
(4, NULL, 'credit', 250.00, 'Payment for services', 'cash'),
(5, NULL, 'credit', 600.00, 'Monthly payment', 'cash'),
(5, NULL, 'debit', 350.00, 'Premium wash service', 'service'); 