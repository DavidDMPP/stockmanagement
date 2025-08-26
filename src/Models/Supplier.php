<?php
/**
 * Supplier Model
 * Model untuk mengelola data pemasok
 */

namespace StockManagement\Models;

use StockManagement\Core\Database;
use PDOException;

class Supplier
{
    private $db;
    private $table = 'suppliers';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Mendapatkan semua supplier
     */
    public function getAll()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY name";
        return $this->db->select($query);
    }

    /**
     * Mendapatkan supplier berdasarkan ID
     */
    public function getById($id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = ?";
        $result = $this->db->select($query, [$id]);
        return $result ? $result[0] : null;
    }

    /**
     * Mendapatkan supplier aktif (semua supplier karena tidak ada kolom is_active)
     */
    public function getActive()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY name";
        return $this->db->select($query);
    }

    /**
     * Membuat supplier baru
     */
    public function create($data)
    {
        if (empty($data['name'])) {
            throw new \Exception('Nama supplier harus diisi');
        }
        
        $query = "INSERT INTO {$this->table} (code, name, address, phone, email) VALUES (?, ?, ?, ?, ?)";
        $params = [
            $data['code'] ?? null,
            $data['name'],
            $data['address'] ?? null,
            $data['phone'] ?? null,
            $data['email'] ?? null
        ];
        
        if ($this->db->execute($query, $params)) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Update supplier
     */
    public function update($id, $data)
    {
        $fields = [];
        $params = [];
        
        foreach ($data as $key => $value) {
            if (in_array($key, ['code', 'name', 'address', 'phone', 'email'])) {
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
     * Hapus supplier
     */
    public function delete($id)
    {
        // Cek apakah supplier masih digunakan oleh produk
        if ($this->isUsedByProducts($id)) {
            throw new \Exception("Supplier tidak dapat dihapus karena masih digunakan oleh produk");
        }
        
        $query = "DELETE FROM {$this->table} WHERE id = ?";
        return $this->db->execute($query, [$id]);
    }

    /**
     * Hapus supplier permanen (alias untuk delete)
     */
    public function forceDelete($id)
    {
        return $this->delete($id);
    }

    /**
     * Cek apakah nama supplier sudah ada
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
     * Cek apakah supplier masih digunakan oleh produk
     */
    public function isUsedByProducts($id)
    {
        $query = "SELECT COUNT(*) as count FROM products WHERE supplier_id = ?";
        $result = $this->db->select($query, [$id]);
        return $result[0]['count'] > 0;
    }

    /**
     * Cek apakah supplier masih digunakan oleh transaksi
     */
    public function isUsedByTransactions($id)
    {
        $query = "SELECT COUNT(*) as count FROM transactions WHERE supplier_id = ?";
        $result = $this->db->select($query, [$id]);
        return $result[0]['count'] > 0;
    }

    /**
     * Mendapatkan jumlah produk per supplier
     */
    public function getProductCount($id = null)
    {
        if ($id) {
            $query = "SELECT COUNT(*) as count FROM products WHERE supplier_id = ?";
            $result = $this->db->select($query, [$id]);
            return $result[0]['count'];
        } else {
            $query = "SELECT s.id, s.name, COUNT(p.id) as product_count 
                     FROM {$this->table} s 
                     LEFT JOIN products p ON s.id = p.supplier_id 
                     GROUP BY s.id, s.name 
                     ORDER BY s.name";
            return $this->db->select($query);
        }
    }

    /**
     * Pencarian supplier berdasarkan nama atau kontak
     */
    public function search($keyword)
    {
        $query = "SELECT * FROM {$this->table} 
                 WHERE name LIKE ? OR phone LIKE ? OR email LIKE ? OR address LIKE ? 
                 ORDER BY name";
        $searchTerm = "%{$keyword}%";
        return $this->db->select($query, [$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
    }
}