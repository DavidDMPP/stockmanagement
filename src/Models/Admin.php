<?php
/**
 * Admin Model
 * Model untuk mengelola data admin
 */

namespace StockManagement\Models;

use StockManagement\Core\Database;
use PDOException;

class Admin
{
    private $db;
    private $table = 'admins';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Mendapatkan semua admin
     */
    public function getAll()
    {
        $query = "SELECT id, username, full_name, created_at, updated_at FROM {$this->table}";
        return $this->db->select($query);
    }

    /**
     * Mendapatkan admin berdasarkan ID
     */
    public function getById($id)
    {
        $query = "SELECT id, username, full_name, created_at, updated_at FROM {$this->table} WHERE id = ?";
        $result = $this->db->select($query, [$id]);
        return $result ? $result[0] : null;
    }

    /**
     * Mendapatkan admin berdasarkan username
     */
    public function getByUsername($username)
    {
        $query = "SELECT * FROM {$this->table} WHERE username = ?";
        $result = $this->db->select($query, [$username]);
        return $result ? $result[0] : null;
    }

    /**
     * Membuat admin baru
     */
    public function create($data)
    {
        if (empty($data['username']) || empty($data['password'])) {
            throw new \Exception('Username dan password harus diisi');
        }
        
        $query = "INSERT INTO {$this->table} (username, password, full_name) VALUES (?, ?, ?)";
        $params = [
            $data['username'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['full_name'] ?? null
        ];
        
        if ($this->db->execute($query, $params)) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Update admin
     */
    public function update($id, $data)
    {
        $fields = [];
        $params = [];
        
        foreach ($data as $key => $value) {
            if ($key === 'password') {
                $fields[] = 'password = ?';
                $params[] = password_hash($value, PASSWORD_DEFAULT);
            } elseif (in_array($key, ['username', 'full_name'])) {
                $fields[] = "{$key} = ?";
                $params[] = $value;
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $params[] = $id;
        $query = "UPDATE {$this->table} SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = ?";
        
        return $this->db->execute($query, $params);
    }

    /**
     * Hapus admin
     */
    public function delete($id)
    {
        $query = "DELETE FROM {$this->table} WHERE id = ?";
        return $this->db->execute($query, [$id]);
    }

    /**
     * Verifikasi login admin
     */
    public function verifyLogin($username, $password)
    {
        $admin = $this->getByUsername($username);
        
        if ($admin && password_verify($password, $admin['password'])) {
            // Hapus password dari hasil
            unset($admin['password']);
            return $admin;
        }
        
        return false;
    }

    /**
     * Cek apakah username sudah ada
     */
    public function usernameExists($username, $excludeId = null)
    {
        $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE username = ?";
        $params = [$username];
        
        if ($excludeId) {
            $query .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $result = $this->db->select($query, $params);
        return $result[0]['count'] > 0;
    }
}