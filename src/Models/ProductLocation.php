<?php
/**
 * ProductLocation Model
 * Model untuk mengelola stok produk per lokasi
 */

namespace StockManagement\Models;

use StockManagement\Core\Database;
use PDOException;

class ProductLocation
{
    private $db;
    private $table = 'product_locations';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Mendapatkan semua data stok produk per lokasi
     */
    public function getAll()
    {
        $query = "SELECT pl.*, p.name as product_name, p.code as product_code, l.name as location_name, u.name as unit_name 
                 FROM {$this->table} pl 
                 JOIN products p ON pl.product_id = p.id 
                 JOIN locations l ON pl.location_id = l.id 
                 LEFT JOIN units u ON p.unit_id = u.id 
                 ORDER BY p.name, l.name";
        return $this->db->select($query);
    }

    /**
     * Mendapatkan stok produk berdasarkan product_id dan location_id
     */
    public function getByProductAndLocation($productId, $locationId)
    {
        $query = "SELECT pl.*, p.name as product_name, p.code as product_code, l.name as location_name 
                 FROM {$this->table} pl 
                 JOIN products p ON pl.product_id = p.id 
                 JOIN locations l ON pl.location_id = l.id 
                 WHERE pl.product_id = ? AND pl.location_id = ?";
        $result = $this->db->select($query, [$productId, $locationId]);
        return $result ? $result[0] : null;
    }

    /**
     * Mendapatkan semua lokasi untuk produk tertentu
     */
    public function getLocationsByProduct($productId)
    {
        $query = "SELECT pl.*, l.name as location_name 
                 FROM {$this->table} pl 
                 JOIN locations l ON pl.location_id = l.id 
                 WHERE pl.product_id = ? 
                 ORDER BY l.name";
        return $this->db->select($query, [$productId]);
    }

    /**
     * Mendapatkan semua produk di lokasi tertentu
     */
    public function getProductsByLocation($locationId)
    {
        $query = "SELECT pl.*, p.name as product_name, p.code as product_code, u.name as unit_name 
                 FROM {$this->table} pl 
                 JOIN products p ON pl.product_id = p.id 
                 LEFT JOIN units u ON p.unit_id = u.id 
                 WHERE pl.location_id = ? AND pl.quantity > 0 
                 ORDER BY p.name";
        return $this->db->select($query, [$locationId]);
    }

    /**
     * Menambah atau update stok produk di lokasi
     */
    public function upsert($productId, $locationId, $quantity)
    {
        // Cek apakah record sudah ada
        $existing = $this->getByProductAndLocation($productId, $locationId);
        
        if ($existing) {
            // Update quantity yang ada
            $newQuantity = $existing['quantity'] + $quantity;
            return $this->updateQuantity($productId, $locationId, $newQuantity);
        } else {
            // Insert record baru
            return $this->create($productId, $locationId, $quantity);
        }
    }

    /**
     * Membuat record stok baru
     */
    public function create($productId, $locationId, $quantity)
    {
        $query = "INSERT INTO {$this->table} (product_id, location_id, quantity) VALUES (?, ?, ?)";
        return $this->db->execute($query, [$productId, $locationId, $quantity]);
    }

    /**
     * Update quantity stok
     */
    public function updateQuantity($productId, $locationId, $quantity)
    {
        $query = "UPDATE {$this->table} SET quantity = ?, updated_at = NOW() WHERE product_id = ? AND location_id = ?";
        return $this->db->execute($query, [$quantity, $productId, $locationId]);
    }

    /**
     * Menambah stok (untuk transaksi masuk)
     */
    public function addStock($productId, $locationId, $quantity)
    {
        return $this->upsert($productId, $locationId, $quantity);
    }

    /**
     * Mengurangi stok (untuk transaksi keluar)
     */
    public function reduceStock($productId, $locationId, $quantity)
    {
        $existing = $this->getByProductAndLocation($productId, $locationId);
        
        if (!$existing) {
            throw new \Exception("Produk tidak ditemukan di lokasi tersebut");
        }
        
        if ($existing['quantity'] < $quantity) {
            throw new \Exception("Stok tidak mencukupi. Stok tersedia: {$existing['quantity']}");
        }
        
        $newQuantity = $existing['quantity'] - $quantity;
        return $this->updateQuantity($productId, $locationId, $newQuantity);
    }

    /**
     * Transfer stok antar lokasi
     */
    public function transferStock($productId, $fromLocationId, $toLocationId, $quantity)
    {
        try {
            $this->db->beginTransaction();
            
            // Kurangi stok dari lokasi asal
            $this->reduceStock($productId, $fromLocationId, $quantity);
            
            // Tambah stok ke lokasi tujuan
            $this->addStock($productId, $toLocationId, $quantity);
            
            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Hapus record stok (jika quantity = 0)
     */
    public function delete($productId, $locationId)
    {
        $query = "DELETE FROM {$this->table} WHERE product_id = ? AND location_id = ?";
        return $this->db->execute($query, [$productId, $locationId]);
    }

    /**
     * Hapus semua stok produk dari semua lokasi
     */
    public function deleteByProduct($productId)
    {
        $query = "DELETE FROM {$this->table} WHERE product_id = ?";
        return $this->db->execute($query, [$productId]);
    }

    /**
     * Hapus semua stok dari lokasi tertentu
     */
    public function deleteByLocation($locationId)
    {
        $query = "DELETE FROM {$this->table} WHERE location_id = ?";
        return $this->db->execute($query, [$locationId]);
    }

    /**
     * Mendapatkan total stok produk di semua lokasi
     */
    public function getTotalStockByProduct($productId)
    {
        $query = "SELECT COALESCE(SUM(quantity), 0) as total_stock FROM {$this->table} WHERE product_id = ?";
        $result = $this->db->select($query, [$productId]);
        return $result[0]['total_stock'];
    }

    /**
     * Mendapatkan total stok di lokasi tertentu
     */
    public function getTotalStockByLocation($locationId)
    {
        $query = "SELECT COALESCE(SUM(quantity), 0) as total_stock FROM {$this->table} WHERE location_id = ?";
        $result = $this->db->select($query, [$locationId]);
        return $result[0]['total_stock'];
    }

    /**
     * Mendapatkan produk dengan stok kosong
     */
    public function getEmptyStock()
    {
        $query = "SELECT p.product_id, p.product_name, p.product_code 
                 FROM products p 
                 LEFT JOIN {$this->table} pl ON p.product_id = pl.product_id 
                 WHERE p.is_active = 1 
                 GROUP BY p.product_id 
                 HAVING COALESCE(SUM(pl.quantity), 0) = 0 
                 ORDER BY p.product_name";
        return $this->db->select($query);
    }

    /**
     * Cleanup - hapus record dengan quantity 0
     */
    public function cleanupZeroStock()
    {
        $query = "DELETE FROM {$this->table} WHERE quantity = 0";
        return $this->db->execute($query);
    }
}