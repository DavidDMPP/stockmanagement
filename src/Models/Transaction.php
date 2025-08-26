<?php
/**
 * Transaction Model
 * Model untuk mengelola transaksi stok (masuk/keluar)
 */

namespace StockManagement\Models;

use StockManagement\Core\Database;
use PDOException;

class Transaction
{
    private $db;
    private $table = 'transactions';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Mendapatkan semua transaksi dengan relasi
     */
    public function getAll($limit = null, $offset = 0)
    {
        $query = "SELECT t.*, p.name as product_name, p.code as product_code, 
                        l.name as location_name, 
                        s.name as supplier_name, a.username as admin_name, u.name as unit_name
                 FROM {$this->table} t
                 LEFT JOIN products p ON t.product_id = p.id
                 LEFT JOIN locations l ON t.location_id = l.id
                 LEFT JOIN suppliers s ON p.supplier_id = s.id
                 LEFT JOIN admins a ON t.created_by = a.id
                 LEFT JOIN units u ON p.unit_id = u.id
                 ORDER BY t.transaction_date DESC, t.created_at DESC";
        
        if ($limit) {
            $query .= " LIMIT {$limit} OFFSET {$offset}";
        }
        
        return $this->db->select($query);
    }

    /**
     * Mendapatkan transaksi berdasarkan ID
     */
    public function getById($id)
    {
        $query = "SELECT t.*, p.name as product_name, p.code as product_code, l.name as location_name, 
                        s.name as supplier_name, a.username as admin_name, u.name as unit_name 
                 FROM {$this->table} t 
                 LEFT JOIN products p ON t.product_id = p.id 
                 LEFT JOIN locations l ON t.location_id = l.id 
                 LEFT JOIN suppliers s ON p.supplier_id = s.id 
                 LEFT JOIN admins a ON t.created_by = a.id 
                 LEFT JOIN units u ON p.unit_id = u.id 
                 WHERE t.id = ?";
        $result = $this->db->select($query, [$id]);
        return $result ? $result[0] : null;
    }

    /**
     * Membuat transaksi baru
     */
    public function create($data)
    {
        // Start transaction
        $this->db->beginTransaction();
        
        try {
            // Insert transaction record
            $query = "INSERT INTO {$this->table} (type, product_id, location_id, 
                     quantity, transaction_date, reference_code, note, created_by) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $params = [
                $data['type'],
                $data['product_id'],
                $data['location_id'],
                $data['quantity'],
                $data['transaction_date'] ?? date('Y-m-d H:i:s'),
                $data['reference_code'] ?? null,
                $data['note'] ?? null,
                $data['created_by'] ?? null
            ];
            
            if (!$this->db->execute($query, $params)) {
                throw new Exception('Failed to create transaction');
            }
            
            $transactionId = $this->db->lastInsertId();
            
            // Update product_locations stock
            $this->updateProductLocationStock(
                $data['product_id'],
                $data['location_id'],
                $data['quantity'],
                $data['type']
            );
            
            $this->db->commit();
            return $transactionId;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Update transaksi
     */
    public function update($id, $data)
    {
        $fields = [];
        $params = [];
        
        $allowedFields = ['type', 'product_id', 'location_id', 
                         'quantity', 'transaction_date', 
                         'reference_code', 'note'];
        
        foreach ($data as $key => $value) {
            if (in_array($key, $allowedFields)) {
                $fields[] = "{$key} = ?";
                $params[] = $value;
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $params[] = $id;
        $query = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = ?";
        
        return $this->db->execute($query, $params);
    }

    /**
     * Hapus transaksi
     */
    public function delete($id)
    {
        $query = "DELETE FROM {$this->table} WHERE id = ?";
        return $this->db->execute($query, [$id]);
    }

    /**
     * Mendapatkan transaksi berdasarkan tipe
     */
    public function getByType($type, $limit = null)
    {
        $query = "SELECT t.*, p.name as product_name, p.code as product_code, l.name as location_name, 
                        s.name as supplier_name, a.username as admin_name, u.name as unit_name
                 FROM {$this->table} t
                 LEFT JOIN products p ON t.product_id = p.id
                 LEFT JOIN locations l ON t.location_id = l.id
                 LEFT JOIN suppliers s ON p.supplier_id = s.id
                 LEFT JOIN admins a ON t.created_by = a.id
                 LEFT JOIN units u ON p.unit_id = u.id
                 WHERE t.type = ?
                 ORDER BY t.transaction_date DESC, t.created_at DESC";
        
        if ($limit) {
            $query .= " LIMIT {$limit}";
        }
        
        return $this->db->select($query, [$type]);
    }

    /**
     * Mendapatkan transaksi berdasarkan produk
     */
    public function getByProduct($productId, $limit = null)
    {
        $query = "SELECT t.*, p.name as product_name, p.code as product_code, l.name as location_name, 
                        s.name as supplier_name, a.username as admin_name, u.name as unit_name 
                 FROM {$this->table} t 
                 LEFT JOIN products p ON t.product_id = p.id 
                 LEFT JOIN locations l ON t.location_id = l.id 
                 LEFT JOIN suppliers s ON p.supplier_id = s.id 
                 LEFT JOIN admins a ON t.created_by = a.id 
                 LEFT JOIN units u ON p.unit_id = u.id 
                 WHERE t.product_id = ? 
                 ORDER BY t.transaction_date DESC, t.created_at DESC";
        
        if ($limit) {
            $query .= " LIMIT {$limit}";
        }
        
        return $this->db->select($query, [$productId]);
    }

    /**
     * Mendapatkan transaksi berdasarkan rentang tanggal
     */
    public function getByDateRange($startDate, $endDate, $type = null)
    {
        $query = "SELECT t.*, p.name as product_name, p.code as product_code, l.name as location_name, 
                        s.name as supplier_name, a.username as admin_name, u.name as unit_name 
                 FROM {$this->table} t 
                 LEFT JOIN products p ON t.product_id = p.id 
                 LEFT JOIN locations l ON t.location_id = l.id 
                 LEFT JOIN suppliers s ON p.supplier_id = s.id 
                 LEFT JOIN admins a ON t.created_by = a.id 
                 LEFT JOIN units u ON p.unit_id = u.id 
                 WHERE DATE(t.transaction_date) BETWEEN ? AND ?";
        
        $params = [$startDate, $endDate];
        
        if ($type) {
            $query .= " AND t.type = ?";
            $params[] = $type;
        }
        
        $query .= " ORDER BY t.transaction_date DESC, t.created_at DESC";
        
        return $this->db->select($query, $params);
    }

    /**
     * Mendapatkan statistik transaksi
     */
    public function getStatistics($startDate = null, $endDate = null)
    {
        $whereClause = "";
        $params = [];
        
        if ($startDate && $endDate) {
            $whereClause = "WHERE DATE(transaction_date) BETWEEN ? AND ?";
            $params = [$startDate, $endDate];
        }
        
        $query = "SELECT 
                    type,
                    COUNT(*) as total_transactions,
                    SUM(quantity) as total_quantity
                 FROM {$this->table} 
                 {$whereClause}
                 GROUP BY type";
        
        return $this->db->select($query, $params);
    }

    /**
     * Mendapatkan transaksi terbaru
     */
    public function getRecent($limit = 10)
    {
        return $this->getAll($limit);
    }

    /**
     * Mendapatkan total nilai transaksi
     */
    public function getTotalValue($type = null, $startDate = null, $endDate = null)
    {
        $query = "SELECT COALESCE(SUM(total_price), 0) as total_value FROM {$this->table} WHERE 1=1";
        $params = [];
        
        if ($type) {
            $query .= " AND type = ?";
            $params[] = $type;
        }
        
        if ($startDate && $endDate) {
            $query .= " AND DATE(transaction_date) BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }
        
        $result = $this->db->select($query, $params);
        return $result[0]['total_value'];
    }

    /**
     * Mendapatkan jumlah transaksi
     */
    public function getCount($type = null, $startDate = null, $endDate = null)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE 1=1";
        $params = [];
        
        if ($type) {
            $query .= " AND type = ?";
            $params[] = $type;
        }
        
        if ($startDate && $endDate) {
            $query .= " AND DATE(transaction_date) BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }
        
        $result = $this->db->select($query, $params);
        return $result[0]['count'];
    }

    /**
     * Cek apakah reference number sudah ada
     */
    public function referenceExists($reference, $excludeId = null)
    {
        if (empty($reference)) return false;
        
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE reference_number = ?";
        $params = [$reference];
        
        if ($excludeId) {
            $query .= " AND transaction_id != ?";
            $params[] = $excludeId;
        }
        
        $result = $this->db->select($query, $params);
        return $result[0]['count'] > 0;
    }
    
    /**
     * Update stok di product_locations berdasarkan transaksi
     */
    private function updateProductLocationStock($productId, $locationId, $quantity, $type)
    {
        // Check if product_location record exists
        $checkQuery = "SELECT quantity FROM product_locations WHERE product_id = ? AND location_id = ?";
        $existing = $this->db->select($checkQuery, [$productId, $locationId]);
        
        if ($existing) {
            // Update existing record
            $currentStock = $existing[0]['quantity'];
            $newStock = ($type === 'in') ? $currentStock + $quantity : $currentStock - $quantity;
            
            // Ensure stock doesn't go negative
            if ($newStock < 0) {
                throw new Exception('Insufficient stock. Current stock: ' . $currentStock . ', Requested: ' . $quantity);
            }
            
            $updateQuery = "UPDATE product_locations SET quantity = ?, updated_at = NOW() WHERE product_id = ? AND location_id = ?";
            $this->db->execute($updateQuery, [$newStock, $productId, $locationId]);
        } else {
            // Create new record (only for 'in' transactions)
            if ($type === 'out') {
                throw new Exception('Cannot perform OUT transaction. No stock found for this product at this location.');
            }
            
            $insertQuery = "INSERT INTO product_locations (product_id, location_id, quantity, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())";
            $this->db->execute($insertQuery, [$productId, $locationId, $quantity]);
        }
    }
}