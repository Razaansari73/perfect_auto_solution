-- Fix vehicles table structure
-- Add payment_status column if it doesn't exist
ALTER TABLE `vehicles` ADD COLUMN IF NOT EXISTS `payment_status` ENUM('Paid', 'Unpaid') DEFAULT 'Unpaid' AFTER `amount`;

-- Update existing records that have NULL payment_status to 'Unpaid'
UPDATE `vehicles` SET `payment_status` = 'Unpaid' WHERE `payment_status` IS NULL OR `payment_status` = '';

-- Create vehicles table if it doesn't exist (complete structure)
CREATE TABLE IF NOT EXISTS `vehicles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `vehicle_type` enum('Car','Bike','Auto') NOT NULL,
  `vehicle_number` varchar(20) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `mobile_number` varchar(20) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` enum('Paid','Unpaid') DEFAULT 'Unpaid',
  `entry_date` date NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  KEY `vehicle_type` (`vehicle_type`),
  KEY `payment_status` (`payment_status`),
  KEY `entry_date` (`entry_date`),
  CONSTRAINT `vehicles_customer_id_fk` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample data if table is empty
INSERT INTO `vehicles` (`vehicle_type`, `vehicle_number`, `customer_name`, `mobile_number`, `amount`, `payment_status`, `entry_date`) 
SELECT * FROM (
    SELECT 'Car' as vehicle_type, 'MH04DV4191' as vehicle_number, 'John Doe' as customer_name, '9876543210' as mobile_number, 700.00 as amount, 'Paid' as payment_status, '2024-08-04' as entry_date
    UNION ALL
    SELECT 'Bike', 'MH04HZ9683', 'Jane Smith', '9876543211', 800.00, 'Unpaid', '2024-08-04'
    UNION ALL
    SELECT 'Auto', 'MH04AB1234', 'Mike Johnson', '9876543212', 1200.00, 'Paid', '2024-08-04'
    UNION ALL
    SELECT 'Car', 'MH04CD5678', 'Sarah Wilson', '9876543213', 7000.00, 'Unpaid', '2024-08-04'
    UNION ALL
    SELECT 'Bike', 'MH04EF9012', 'David Brown', '9876543214', 500.00, 'Paid', '2024-08-04'
) AS temp
WHERE NOT EXISTS (SELECT 1 FROM `vehicles` LIMIT 1); 