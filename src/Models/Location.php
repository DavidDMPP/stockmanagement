<?php
/**
 * Location Model
 * Model untuk mengelola data lokasi penyimpanan
 */

namespace StockManagement\Models;

use StockManagement\Core\Database;
use PDOException;

class Location
{
    private $db;
    private $table = 'locations';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Mendapatkan semua lokasi
     */
    public function getAll()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY name";
        return $this->db->select($query);
    }

    /**
     * Mendapatkan lokasi berdasarkan ID
     */
    public function getById($id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = ?";
        $result = $this->db->select($query, [$id]);
        return $result ? $result[0] : null;
    }

    /**
     * Mendapatkan lokasi aktif (semua lokasi karena tidak ada kolom is_active)
     */
    public function getActive()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY name";
        return $this->db->select($query);
    }

    /**
     * Membuat lokasi baru
     */
    public function create($data)
    {
        if (empty($data['name'])) {
            throw new \Exception('Nama lokasi harus diisi');
        }
        
        $query = "INSERT INTO {$this->table} (name, description) VALUES (?, ?)";
        $params = [
            $data['name'],
            $data['description'] ?? null
        ];
        
        if ($this->db->execute($query, $params)) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Update lokasi
     */
    public function update($id, $data)
    {
        $fields = [];
        $params = [];
        
        foreach ($data as $key => $value) {
            if (in_array($key, ['name', 'description'])) {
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
     * Hapus lokasi
     */
    public function delete($id)
    {
        // Cek apakah lokasi masih digunakan oleh product_locations
        if ($this->isUsedByProducts($id)) {
            throw new \Exception("Lokasi tidak dapat dihapus karena masih digunakan oleh produk");
        }
        
        $query = "DELETE FROM {$this->table} WHERE id = ?";
        return $this->db->execute($query, [$id]);
    }

    /**
     * Hapus lokasi permanen (alias untuk delete)
     */
    public function forceDelete($id)
    {
        return $this->delete($id);
    }

    /**
     * Cek apakah nama lokasi sudah ada
     */
    public function nameExists($name, $excludeId = null)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE name = ?";
        $params = [$name];
        
        if ($excludeId) {
            $query .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $result = $this->db->select($query, $params);
        return $result[0]['count'] > 0;
    }

    /**
     * Cek apakah lokasi masih digunakan oleh produk
     */
    public function isUsedByProducts($id)
    {
        $query = "SELECT COUNT(*) as count FROM product_locations WHERE location_id = ?";
        $result = $this->db->select($query, [$id]);
        return $result[0]['count'] > 0;
    }

    /**
     * Mendapatkan jumlah produk per lokasi
     */
    public function getProductCount($id = null)
    {
        if ($id) {
            $query = "SELECT COUNT(DISTINCT product_id) as count FROM product_locations WHERE location_id = ?";
            $result = $this->db->select($query, [$id]);
            return $result[0]['count'];
        } else {
            $query = "SELECT l.id, l.name, 
                            COUNT(DISTINCT pl.product_id) as product_count,
                            COALESCE(SUM(pl.quantity), 0) as total_stock
                     FROM {$this->table} l 
                     LEFT JOIN product_locations pl ON l.id = pl.location_id 
                     GROUP BY l.id, l.name 
                     ORDER BY l.name";
            return $this->db->select($query);
        }
    }

    /**
     * Mendapatkan total stok per lokasi
     */
    public function getTotalStock($id)
    {
        $query = "SELECT COALESCE(SUM(quantity), 0) as total_stock FROM product_locations WHERE location_id = ?";
        $result = $this->db->select($query, [$id]);
        return $result[0]['total_stock'];
    }

    /**
     * Mendapatkan produk yang ada di lokasi tertentu
     */
    public function getProductsInLocation($id)
    {
        $query = "SELECT pl.*, p.name as product_name, p.code as product_code, u.name as unit_name 
                 FROM product_locations pl 
                 JOIN products p ON pl.product_id = p.id 
                 LEFT JOIN units u ON p.unit_id = u.id 
                 WHERE pl.location_id = ? AND pl.quantity > 0 
                 ORDER BY p.name";
        return $this->db->select($query, [$id]);
    }
}