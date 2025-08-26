<?php

namespace StockManagement\Models;

use StockManagement\Core\Database;
use PDO;
use Exception;

class StockAlert
{
    private $db;
    private $table = 'stock_alerts';
    
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($data)
    {
        try {
            $sql = "INSERT INTO {$this->table} (product_id, location_id, alert_type, threshold_value, current_value, message, is_active, created_at) 
                    VALUES (:product_id, :location_id, :alert_type, :threshold_value, :current_value, :message, :is_active, NOW())";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':product_id' => $data['product_id'],
                ':location_id' => $data['location_id'],
                ':alert_type' => $data['alert_type'],
                ':threshold_value' => $data['threshold_value'],
                ':current_value' => $data['current_value'],
                ':message' => $data['message'],
                ':is_active' => $data['is_active'] ?? true
            ]);
            
            return $this->db->lastInsertId();
        } catch (Exception $e) {
            throw new Exception("Error creating stock alert: " . $e->getMessage());
        }
    }
    
    public function getAll($limit = 50)
    {
        try {
            $sql = "SELECT sa.*, p.name as product_name, p.code as product_code, l.name as location_name
                    FROM {$this->table} sa
                    LEFT JOIN products p ON sa.product_id = p.id
                    LEFT JOIN locations l ON sa.location_id = l.id
                    ORDER BY sa.created_at DESC
                    LIMIT :limit";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error fetching stock alerts: " . $e->getMessage());
        }
    }
    
    public function getActive($limit = 50)
    {
        try {
            $sql = "SELECT sa.*, p.name as product_name, p.code as product_code, l.name as location_name
                    FROM {$this->table} sa
                    LEFT JOIN products p ON sa.product_id = p.id
                    LEFT JOIN locations l ON sa.location_id = l.id
                    WHERE sa.is_active = 1
                    ORDER BY sa.created_at DESC
                    LIMIT :limit";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error fetching active stock alerts: " . $e->getMessage());
        }
    }
    
    public function getByType($alertType, $limit = 50)
    {
        try {
            $sql = "SELECT sa.*, p.name as product_name, p.code as product_code, l.name as location_name
                    FROM {$this->table} sa
                    LEFT JOIN products p ON sa.product_id = p.id
                    LEFT JOIN locations l ON sa.location_id = l.id
                    WHERE sa.alert_type = :alert_type AND sa.is_active = 1
                    ORDER BY sa.created_at DESC
                    LIMIT :limit";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':alert_type', $alertType, PDO::PARAM_STR);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error fetching stock alerts by type: " . $e->getMessage());
        }
    }
    
    public function markAsRead($id)
    {
        try {
            $sql = "UPDATE {$this->table} SET is_active = 0, updated_at = NOW() WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error marking alert as read: " . $e->getMessage());
        }
    }
    
    public function checkLowStock()
    {
        try {
            // Get products with stock below minimum threshold
            $sql = "SELECT pl.*, p.name as product_name, p.code as product_code, l.name as location_name
                    FROM product_locations pl
                    LEFT JOIN products p ON pl.product_id = p.id
                    LEFT JOIN locations l ON pl.location_id = l.id
                    WHERE pl.quantity <= pl.min_stock AND pl.min_stock > 0";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            $lowStockItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Create alerts for low stock items
            foreach ($lowStockItems as $item) {
                // Check if alert already exists and is active
                $existingAlert = $this->checkExistingAlert($item['product_id'], $item['location_id'], 'low_stock');
                
                if (!$existingAlert) {
                    $this->create([
                        'product_id' => $item['product_id'],
                        'location_id' => $item['location_id'],
                        'alert_type' => 'low_stock',
                        'threshold_value' => $item['min_stock'],
                        'current_value' => $item['quantity'],
                        'message' => "Stok {$item['product_name']} di {$item['location_name']} sudah mencapai batas minimum ({$item['quantity']}/{$item['min_stock']})",
                        'is_active' => true
                    ]);
                }
            }
            
            return $lowStockItems;
        } catch (Exception $e) {
            throw new Exception("Error checking low stock: " . $e->getMessage());
        }
    }
    
    public function checkExistingAlert($productId, $locationId, $alertType)
    {
        try {
            $sql = "SELECT id FROM {$this->table} 
                    WHERE product_id = :product_id AND location_id = :location_id 
                    AND alert_type = :alert_type AND is_active = 1
                    LIMIT 1";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':product_id' => $productId,
                ':location_id' => $locationId,
                ':alert_type' => $alertType
            ]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error checking existing alert: " . $e->getMessage());
        }
    }
    
    public function getAlertCount()
    {
        try {
            $sql = "SELECT COUNT(*) as total FROM {$this->table} WHERE is_active = 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'];
        } catch (Exception $e) {
            throw new Exception("Error getting alert count: " . $e->getMessage());
        }
    }
}