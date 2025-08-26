<?php
/**
 * Unit Model
 * Model untuk mengelola data satuan produk
 */

namespace StockManagement\Models;

use StockManagement\Core\Database;
use PDOException;

class Unit
{
    private $db;
    private $table = 'units';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Mendapatkan semua unit
     */
    public function getAll()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY name";
        return $this->db->select($query);
    }

    /**
     * Mendapatkan unit berdasarkan ID
     */
    public function getById($id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = ?";
        $result = $this->db->select($query, [$id]);
        return $result ? $result[0] : null;
    }

    /**
     * Mendapatkan unit aktif (semua unit karena tidak ada kolom is_active)
     */
    public function getActive()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY name";
        return $this->db->select($query);
    }

    /**
     * Membuat unit baru
     */
    public function create($data)
    {
        if (empty($data['name'])) {
            throw new \Exception('Nama unit harus diisi');
        }
        
        $query = "INSERT INTO {$this->table} (name, symbol) VALUES (?, ?)";
        $params = [
            $data['name'],
            $data['symbol'] ?? null
        ];
        
        if ($this->db->execute($query, $params)) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Update unit
     */
    public function update($id, $data)
    {
        $fields = [];
        $params = [];
        
        foreach ($data as $key => $value) {
            if (in_array($key, ['name', 'symbol'])) {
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
     * Hapus unit
     */
    public function delete($id)
    {
        // Cek apakah unit masih digunakan oleh produk
        if ($this->isUsedByProducts($id)) {
            throw new \Exception("Unit tidak dapat dihapus karena masih digunakan oleh produk");
        }
        
        $query = "DELETE FROM {$this->table} WHERE id = ?";
        return $this->db->execute($query, [$id]);
    }

    /**
     * Hapus unit permanen (alias untuk delete)
     */
    public function forceDelete($id)
    {
        return $this->delete($id);
    }

    /**
     * Cek apakah nama unit sudah ada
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
     * Cek apakah simbol unit sudah ada
     */
    public function symbolExists($symbol, $excludeId = null)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE unit_symbol = ?";
        $params = [$symbol];
        
        if ($excludeId) {
            $query .= " AND unit_id != ?";
            $params[] = $excludeId;
        }
        
        $result = $this->db->select($query, $params);
        return $result[0]['count'] > 0;
    }

    /**
     * Cek apakah unit masih digunakan oleh produk
     */
    public function isUsedByProducts($id)
    {
        $query = "SELECT COUNT(*) as count FROM products WHERE unit_id = ?";
        $result = $this->db->select($query, [$id]);
        return $result[0]['count'] > 0;
    }

    /**
     * Mendapatkan jumlah produk per unit
     */
    public function getProductCount($id = null)
    {
        if ($id) {
            $query = "SELECT COUNT(*) as count FROM products WHERE unit_id = ?";
            $result = $this->db->select($query, [$id]);
            return $result[0]['count'];
        } else {
            $query = "SELECT u.id, u.name, u.symbol, COUNT(p.id) as product_count 
                     FROM {$this->table} u 
                     LEFT JOIN products p ON u.id = p.unit_id 
                     GROUP BY u.id, u.name, u.symbol 
                     ORDER BY u.name";
            return $this->db->select($query);
        }
    }
}