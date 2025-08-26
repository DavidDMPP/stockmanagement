<?php
/**
 * Product Model
 * Model untuk mengelola data produk
 */

namespace StockManagement\Models;

use StockManagement\Core\Database;
use PDOException;

class Product
{
    private $db;
    private $table = 'products';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Mendapatkan semua produk dengan relasi
     */
    public function getAll()
    {
        $query = "SELECT p.*, c.name as category_name, s.name as supplier_name, u.name as unit_name, u.symbol as unit_symbol 
                 FROM {$this->table} p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 LEFT JOIN suppliers s ON p.supplier_id = s.id 
                 LEFT JOIN units u ON p.unit_id = u.id 
                 ORDER BY p.name";
        return $this->db->select($query);
    }

    /**
     * Mendapatkan produk berdasarkan ID
     */
    public function getById($id)
    {
        $query = "SELECT p.*, c.name as category_name, s.name as supplier_name, u.name as unit_name, u.symbol as unit_symbol 
                 FROM {$this->table} p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 LEFT JOIN suppliers s ON p.supplier_id = s.id 
                 LEFT JOIN units u ON p.unit_id = u.id 
                 WHERE p.id = ?";
        $result = $this->db->select($query, [$id]);
        return $result ? $result[0] : null;
    }

    /**
     * Mendapatkan produk aktif (semua produk karena tidak ada kolom is_active)
     */
    public function getActive()
    {
        $query = "SELECT p.*, c.name as category_name, s.name as supplier_name, u.name as unit_name, u.symbol as unit_symbol 
                 FROM {$this->table} p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 LEFT JOIN suppliers s ON p.supplier_id = s.id 
                 LEFT JOIN units u ON p.unit_id = u.id 
                 ORDER BY p.name";
        return $this->db->select($query);
    }

    /**
     * Membuat produk baru
     */
    public function create($data)
    {
        if (empty($data['name'])) {
            throw new \Exception('Nama produk harus diisi');
        }
        
        $query = "INSERT INTO {$this->table} (code, name, category_id, supplier_id, unit_id, 
                 min_stock, max_stock, usage_avg) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $params = [
            $data['code'] ?? null,
            $data['name'],
            $data['category_id'],
            $data['supplier_id'] ?? null,
            $data['unit_id'],
            $data['min_stock'] ?? 0,
            $data['max_stock'] ?? 0,
            $data['usage_avg'] ?? 0
        ];
        
        if ($this->db->execute($query, $params)) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Update produk
     */
    public function update($id, $data)
    {
        $fields = [];
        $params = [];
        
        $allowedFields = ['code', 'name', 'category_id', 'supplier_id', 
                         'unit_id', 'min_stock', 'max_stock', 'usage_avg'];
        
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
     * Hapus produk
     */
    public function delete($id)
    {
        // Cek apakah produk masih memiliki stok
        if ($this->getTotalStock($id) > 0) {
            throw new \Exception("Produk tidak dapat dihapus karena masih memiliki stok");
        }
        
        $query = "DELETE FROM {$this->table} WHERE id = ?";
        return $this->db->execute($query, [$id]);
    }

    /**
     * Hapus produk permanen (alias untuk delete)
     */
    public function forceDelete($id)
    {
        return $this->delete($id);
    }

    /**
     * Cek apakah kode produk sudah ada
     */
    public function codeExists($code, $excludeId = null)
    {
        if (empty($code)) return false;
        
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE code = ?";
        $params = [$code];
        
        if ($excludeId) {
            $query .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $result = $this->db->select($query, $params);
        return $result[0]['count'] > 0;
    }

    /**
     * Cek apakah produk masih memiliki stok
     */
    public function hasStock($id)
    {
        $query = "SELECT COUNT(*) as count FROM product_locations WHERE product_id = ? AND quantity > 0";
        $result = $this->db->select($query, [$id]);
        return $result[0]['count'] > 0;
    }

    /**
     * Mendapatkan total stok produk
     */
    public function getTotalStock($id)
    {
        $query = "SELECT COALESCE(SUM(quantity), 0) as total_stock FROM product_locations WHERE product_id = ?";
        $result = $this->db->select($query, [$id]);
        return $result[0]['total_stock'];
    }

    /**
     * Mendapatkan stok produk per lokasi
     */
    public function getStockByLocation($id)
    {
        $query = "SELECT pl.*, l.name as location_name 
                 FROM product_locations pl 
                 JOIN locations l ON pl.location_id = l.id 
                 WHERE pl.product_id = ? 
                 ORDER BY l.name";
        return $this->db->select($query, [$id]);
    }

    /**
     * Pencarian produk
     */
    public function search($keyword)
    {
        $query = "SELECT p.*, c.name as category_name, s.name as supplier_name, u.name as unit_name, u.symbol as unit_symbol 
                 FROM {$this->table} p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 LEFT JOIN suppliers s ON p.supplier_id = s.id 
                 LEFT JOIN units u ON p.unit_id = u.id 
                 WHERE p.name LIKE ? OR p.code LIKE ? 
                 ORDER BY p.name";
        $searchTerm = "%{$keyword}%";
        return $this->db->select($query, [$searchTerm, $searchTerm]);
    }

    /**
     * Mendapatkan produk berdasarkan kategori
     */
    public function getByCategory($categoryId)
    {
        $query = "SELECT p.*, c.name as category_name, s.name as supplier_name, u.name as unit_name, u.symbol as unit_symbol 
                 FROM {$this->table} p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 LEFT JOIN suppliers s ON p.supplier_id = s.id 
                 LEFT JOIN units u ON p.unit_id = u.id 
                 WHERE p.category_id = ? 
                 ORDER BY p.name";
        return $this->db->select($query, [$categoryId]);
    }

    /**
     * Mendapatkan produk dengan stok rendah
     */
    public function getLowStock()
    {
        $query = "SELECT p.*, c.name as category_name, s.name as supplier_name, u.name as unit_name, u.symbol as unit_symbol,
                        COALESCE(SUM(pl.quantity), 0) as current_stock
                 FROM {$this->table} p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 LEFT JOIN suppliers s ON p.supplier_id = s.id 
                 LEFT JOIN units u ON p.unit_id = u.id 
                 LEFT JOIN product_locations pl ON p.id = pl.product_id 
                 GROUP BY p.id 
                 HAVING current_stock <= p.min_stock AND p.min_stock > 0 
                 ORDER BY current_stock ASC";
        return $this->db->select($query);
    }

    /**
     * Mendapatkan produk dengan stok berlebih
     */
    public function getOverStock()
    {
        $query = "SELECT p.*, c.name as category_name, s.name as supplier_name, u.name as unit_name, u.symbol as unit_symbol,
                        COALESCE(SUM(pl.quantity), 0) as current_stock
                 FROM {$this->table} p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 LEFT JOIN suppliers s ON p.supplier_id = s.id 
                 LEFT JOIN units u ON p.unit_id = u.id 
                 LEFT JOIN product_locations pl ON p.id = pl.product_id 
                 WHERE p.max_stock > 0 
                 GROUP BY p.id 
                 HAVING current_stock > p.max_stock 
                 ORDER BY current_stock DESC";
        return $this->db->select($query);
    }
}