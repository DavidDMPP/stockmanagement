-- Advanced Features Database Tables
-- Stock Management System
-- Created for Analytics, Forecasting, Monitoring & Alerts, and Audit Trail

-- 1. Audit Logs Table
CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    action VARCHAR(50) NOT NULL,
    table_name VARCHAR(50) NOT NULL,
    record_id INT NULL,
    old_values TEXT NULL,
    new_values TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE,
    INDEX idx_admin_id (admin_id),
    INDEX idx_table_name (table_name),
    INDEX idx_created_at (created_at)
);

-- 2. Stock Alerts Table
CREATE TABLE IF NOT EXISTS stock_alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    location_id INT NOT NULL,
    alert_type ENUM('low_stock', 'out_of_stock', 'reorder_point', 'overstock') NOT NULL,
    threshold_value DECIMAL(10,2) NULL,
    current_value DECIMAL(10,2) NULL,
    message TEXT NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE CASCADE,
    INDEX idx_product_location (product_id, location_id),
    INDEX idx_alert_type (alert_type),
    INDEX idx_is_active (is_active),
    INDEX idx_created_at (created_at)
);

-- 3. Stock Forecasts Table
CREATE TABLE IF NOT EXISTS stock_forecasts (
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
);

-- Insert sample audit log entries
INSERT INTO audit_logs (admin_id, action, table_name, record_id, old_values, new_values) VALUES
(1, 'CREATE', 'products', 1, NULL, '{"name":"Sample Product","code":"SP001"}'),
(1, 'UPDATE', 'products', 1, '{"quantity":100}', '{"quantity":90}'),
(1, 'CREATE', 'transactions', 1, NULL, '{"type":"out","quantity":10}');

-- Insert sample stock alerts
INSERT INTO stock_alerts (product_id, location_id, alert_type, threshold_value, current_value, message, is_active) VALUES
(1, 1, 'low_stock', 10, 5, 'Stock rendah untuk produk di lokasi utama', TRUE),
(2, 1, 'reorder_point', 20, 15, 'Produk mencapai reorder point', TRUE);

-- Insert sample stock forecasts
INSERT INTO stock_forecasts (product_id, location_id, current_stock, usage_average, forecast_period, predicted_usage, reorder_point, reorder_quantity, lead_time, status, forecast_date) VALUES
(1, 1, 50, 2.5, 30, 75, 20, 100, 7, 'sufficient', CURDATE()),
(2, 1, 15, 1.8, 30, 54, 25, 80, 5, 'need_reorder', CURDATE());

-- Create views for easier data access

-- View for active alerts with product and location names
CREATE OR REPLACE VIEW v_active_alerts AS
SELECT 
    sa.id,
    sa.alert_type,
    sa.threshold_value,
    sa.current_value,
    sa.message,
    sa.created_at,
    p.name AS product_name,
    p.code AS product_code,
    l.name AS location_name,
    l.code AS location_code
FROM stock_alerts sa
JOIN products p ON sa.product_id = p.id
JOIN locations l ON sa.location_id = l.id
WHERE sa.is_active = TRUE
ORDER BY sa.created_at DESC;

-- View for latest forecasts with product and location names
CREATE OR REPLACE VIEW v_latest_forecasts AS
SELECT 
    sf.id,
    sf.current_stock,
    sf.usage_average,
    sf.predicted_usage,
    sf.reorder_point,
    sf.reorder_quantity,
    sf.lead_time,
    sf.status,
    sf.forecast_date,
    p.name AS product_name,
    p.code AS product_code,
    l.name AS location_name,
    l.code AS location_code
FROM stock_forecasts sf
JOIN products p ON sf.product_id = p.id
JOIN locations l ON sf.location_id = l.id
WHERE sf.forecast_date = (
    SELECT MAX(forecast_date) 
    FROM stock_forecasts sf2 
    WHERE sf2.product_id = sf.product_id 
    AND sf2.location_id = sf.location_id
)
ORDER BY sf.created_at DESC;

-- View for audit trail with admin names
CREATE OR REPLACE VIEW v_audit_trail AS
SELECT 
    al.id,
    al.action,
    al.table_name,
    al.record_id,
    al.old_values,
    al.new_values,
    al.created_at,
    a.username AS admin_username,
    a.email AS admin_email
FROM audit_logs al
JOIN admins a ON al.admin_id = a.id
ORDER BY al.created_at DESC;

-- View for multi-location stock summary
CREATE OR REPLACE VIEW v_multi_location_summary AS
SELECT 
    p.id AS product_id,
    p.name AS product_name,
    p.code AS product_code,
    COUNT(DISTINCT pl.location_id) AS location_count,
    SUM(pl.quantity) AS total_stock,
    AVG(pl.quantity) AS avg_stock_per_location,
    MIN(pl.quantity) AS min_stock_location,
    MAX(pl.quantity) AS max_stock_location
FROM products p
JOIN product_locations pl ON p.id = pl.product_id
GROUP BY p.id, p.name, p.code
HAVING COUNT(DISTINCT pl.location_id) > 1
ORDER BY total_stock DESC;

-- Indexes for better performance
CREATE INDEX idx_audit_logs_composite ON audit_logs(admin_id, table_name, created_at);
CREATE INDEX idx_stock_alerts_composite ON stock_alerts(product_id, location_id, is_active, alert_type);
CREATE INDEX idx_stock_forecasts_composite ON stock_forecasts(product_id, location_id, forecast_date, status);

-- Triggers for automatic audit logging (optional)
DELIMITER //

CREATE TRIGGER tr_products_audit_insert
AFTER INSERT ON products
FOR EACH ROW
BEGIN
    INSERT INTO audit_logs (admin_id, action, table_name, record_id, new_values)
    VALUES (1, 'CREATE', 'products', NEW.id, 
            CONCAT('{"name":"', NEW.name, '","code":"', NEW.code, '","price":', NEW.price, '}'));
END//

CREATE TRIGGER tr_products_audit_update
AFTER UPDATE ON products
FOR EACH ROW
BEGIN
    INSERT INTO audit_logs (admin_id, action, table_name, record_id, old_values, new_values)
    VALUES (1, 'UPDATE', 'products', NEW.id,
            CONCAT('{"name":"', OLD.name, '","code":"', OLD.code, '","price":', OLD.price, '}'),
            CONCAT('{"name":"', NEW.name, '","code":"', NEW.code, '","price":', NEW.price, '}'));
END//

CREATE TRIGGER tr_products_audit_delete
AFTER DELETE ON products
FOR EACH ROW
BEGIN
    INSERT INTO audit_logs (admin_id, action, table_name, record_id, old_values)
    VALUES (1, 'DELETE', 'products', OLD.id,
            CONCAT('{"name":"', OLD.name, '","code":"', OLD.code, '","price":', OLD.price, '}'));
END//

DELIMITER ;

-- Comments for documentation
ALTER TABLE audit_logs COMMENT = 'Stores all system activities for audit trail';
ALTER TABLE stock_alerts COMMENT = 'Manages stock alerts and notifications';
ALTER TABLE stock_forecasts COMMENT = 'Stores stock forecasting data and predictions';