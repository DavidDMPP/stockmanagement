<?php
/**
 * Category Model
 * Model untuk mengelola data kategori produk
 */

namespace StockManagement\Models;

use StockManagement\Core\Database;
use PDOException;

class Category
{
    private $db;
    private $table = 'categories';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Mendapatkan semua kategori
     */
    public function getAll()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY name";
        return $this->db->select($query);
    }

    /**
     * Mendapatkan kategori berdasarkan ID
     */
    public function getById($id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = ?";
        $result = $this->db->select($query, [$id]);
        return $result ? $result[0] : null;
    }

    /**
     * Mendapatkan kategori aktif (semua kategori karena tidak ada kolom is_active)
     */
    public function getActive()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY name";
        return $this->db->select($query);
    }

    /**
     * Membuat kategori baru
     */
    public function create($data)
    {
        if (empty($data['name'])) {
            throw new \Exception('Nama kategori harus diisi');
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
     * Update kategori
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
     * Hapus kategori
     */
    public function delete($id)
    {
        // Cek apakah kategori masih digunakan oleh produk
        if ($this->isUsedByProducts($id)) {
            throw new \Exception("Kategori tidak dapat dihapus karena masih digunakan oleh produk");
        }
        
        $query = "DELETE FROM {$this->table} WHERE id = ?";
        return $this->db->execute($query, [$id]);
    }

    /**
     * Hapus kategori permanen (alias untuk delete)
     */
    public function forceDelete($id)
    {
        return $this->delete($id);
    }

    /**
     * Cek apakah nama kategori sudah ada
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
     * Cek apakah kategori masih digunakan oleh produk
     */
    public function isUsedByProducts($id)
    {
        $query = "SELECT COUNT(*) as count FROM products WHERE category_id = ?";
        $result = $this->db->select($query, [$id]);
        return $result[0]['count'] > 0;
    }

    /**
     * Mendapatkan jumlah produk per kategori
     */
    public function getProductCount($id = null)
    {
        if ($id) {
            $query = "SELECT COUNT(*) as count FROM products WHERE category_id = ?";
            $result = $this->db->select($query, [$id]);
            return $result[0]['count'];
        } else {
            $query = "SELECT c.id, c.name, COUNT(p.id) as product_count 
                     FROM {$this->table} c 
                     LEFT JOIN products p ON c.id = p.category_id 
                     GROUP BY c.id, c.name 
                     ORDER BY c.name";
            return $this->db->select($query);
        }
    }
}