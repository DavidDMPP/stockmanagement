<?php
require_once 'config/autoload.php';

use StockManagement\Core\Database;

try {
    $db = Database::getInstance();
    $pdo = $db->getConnection();
    
    echo "🔄 Updating stock_forecasts table structure...\n";
    
    // Drop existing stock_forecasts table if exists
    $pdo->exec("DROP TABLE IF EXISTS stock_forecasts");
    echo "✅ Dropped existing stock_forecasts table\n";
    
    // Create new stock_forecasts table with location_id
    $createTableSQL = "
    CREATE TABLE stock_forecasts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_id INT NOT NULL,
        location_id INT NOT NULL,
        current_stock DECIMAL(10,2) NOT NULL,
        usage_average DECIMAL(10,2) NOT NULL DEFAULT 0,
        forecast_period INT NOT NULL DEFAULT 30,
        predicted_usage DECIMAL(10,2) NOT NULL DEFAULT 0,
        reorder_point DECIMAL(10,2) NOT NULL DEFAULT 0,
        reorder_quantity DECIMAL(10,2) NOT NULL DEFAULT 0,
        lead_time INT NOT NULL DEFAULT 7,
        status ENUM('sufficient', 'low', 'need_reorder', 'critical') NOT NULL DEFAULT 'sufficient',
        forecast_date DATE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
        FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE CASCADE,
        INDEX idx_product_location (product_id, location_id),
        INDEX idx_forecast_date (forecast_date),
        INDEX idx_status (status),
        INDEX idx_created_at (created_at),
        UNIQUE KEY unique_forecast (product_id, location_id, forecast_date)
    )
    ";
    
    $pdo->exec($createTableSQL);
    echo "✅ Created new stock_forecasts table with location_id\n";
    
    // Create stock_alerts table if not exists
    $createAlertsSQL = "
    CREATE TABLE IF NOT EXISTS stock_alerts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_id INT NOT NULL,
        location_id INT NOT NULL,
        alert_type ENUM('low_stock', 'out_of_stock', 'reorder_needed', 'expired') NOT NULL,
        message TEXT NOT NULL,
        threshold_value DECIMAL(10,2),
        current_value DECIMAL(10,2),
        is_read BOOLEAN DEFAULT FALSE,
        is_resolved BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        resolved_at TIMESTAMP NULL,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
        FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE CASCADE,
        INDEX idx_product_location (product_id, location_id),
        INDEX idx_alert_type (alert_type),
        INDEX idx_is_read (is_read),
        INDEX idx_created_at (created_at)
    )
    ";
    
    $pdo->exec($createAlertsSQL);
    echo "✅ Created stock_alerts table\n";
    
    echo "\n✅ Database structure updated successfully!\n";
    
} catch (Exception $e) {
    echo "❌ Error updating database: " . $e->getMessage() . "\n";
}
?>