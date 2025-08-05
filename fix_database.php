<?php
// Database fix script for vehicles table
// Run this script to fix the payment_status column issue

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'perfect_management';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connected to database successfully!\n";
    
    // Check if payment_status column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM vehicles LIKE 'payment_status'");
    $columnExists = $stmt->rowCount() > 0;
    
    if (!$columnExists) {
        echo "Adding payment_status column...\n";
        $pdo->exec("ALTER TABLE vehicles ADD COLUMN payment_status ENUM('Paid', 'Unpaid') DEFAULT 'Unpaid' AFTER amount");
        echo "payment_status column added successfully!\n";
    } else {
        echo "payment_status column already exists.\n";
    }
    
    // Update existing records with NULL payment_status
    $stmt = $pdo->prepare("UPDATE vehicles SET payment_status = 'Unpaid' WHERE payment_status IS NULL OR payment_status = ''");
    $affectedRows = $stmt->execute();
    echo "Updated $affectedRows records with NULL payment_status to 'Unpaid'.\n";
    
    // Show current data
    $stmt = $pdo->query("SELECT id, vehicle_type, vehicle_number, customer_name, payment_status FROM vehicles LIMIT 5");
    echo "\nCurrent vehicle data:\n";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: {$row['id']}, Type: {$row['vehicle_type']}, Number: {$row['vehicle_number']}, Customer: {$row['customer_name']}, Status: {$row['payment_status']}\n";
    }
    
    echo "\nDatabase fix completed successfully!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?> 