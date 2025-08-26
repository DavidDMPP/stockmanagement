<?php
/**
 * Transaction Service
 * Service untuk mengelola transaksi stok (masuk/keluar)
 */

namespace StockManagement\Services;

use StockManagement\Models\Transaction;
use StockManagement\Models\Product;
use StockManagement\Models\ProductLocation;
use StockManagement\Core\Database;

class TransactionService
{
    private $transactionModel;
    private $productModel;
    private $productLocationModel;
    private $masterDataService;
    private $db;

    public function __construct()
    {
        $this->transactionModel = new Transaction();
        $this->productModel = new Product();
        $this->productLocationModel = new ProductLocation();
        $this->masterDataService = new MasterDataService();
        $this->db = Database::getInstance();
    }

    /**
     * Membuat transaksi baru (masuk/keluar)
     */
    public function createTransaction($data)
    {
        // Validasi input
        $this->validateTransactionData($data);

        // Validasi produk dan lokasi
        $product = $this->productModel->getById($data['product_id']);
        if (!$product) {
            throw new \Exception("Produk tidak ditemukan");
        }

        $this->masterDataService->validateProductReferences(
            $product['category_id'],
            $product['supplier_id'],
            $product['unit_id'],
            $data['location_id']
        );

        // Validasi supplier untuk transaksi masuk
        if ($data['transaction_type'] === 'in' && !empty($data['supplier_id'])) {
            $this->masterDataService->validateProductReferences(
                $product['category_id'],
                $data['supplier_id'],
                $product['unit_id']
            );
        }

        // Validasi stok untuk transaksi keluar
        if ($data['transaction_type'] === 'out') {
            $currentStock = $this->productLocationModel->getByProductAndLocation(
                $data['product_id'], 
                $data['location_id']
            );
            
            $availableStock = $currentStock ? $currentStock['quantity'] : 0;
            if ($availableStock < $data['quantity']) {
                throw new \Exception("Stok tidak mencukupi. Stok tersedia: {$availableStock}");
            }
        }

        // Validasi reference number jika ada
        if (!empty($data['reference_number']) && $this->transactionModel->referenceExists($data['reference_number'])) {
            throw new \Exception("Nomor referensi sudah ada");
        }

        try {
            $this->db->beginTransaction();

            // Buat transaksi
            $transactionId = $this->transactionModel->create($data);
            if (!$transactionId) {
                throw new \Exception("Gagal membuat transaksi");
            }

            // Update stok berdasarkan tipe transaksi
            if ($data['transaction_type'] === 'in') {
                $this->productLocationModel->addStock(
                    $data['product_id'],
                    $data['location_id'],
                    $data['quantity']
                );
            } else {
                $this->productLocationModel->reduceStock(
                    $data['product_id'],
                    $data['location_id'],
                    $data['quantity']
                );
            }

            $this->db->commit();
            return $transactionId;
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Update transaksi
     */
    public function updateTransaction($id, $data)
    {
        // Cek apakah transaksi ada
        $transaction = $this->transactionModel->getById($id);
        if (!$transaction) {
            throw new \Exception("Transaksi tidak ditemukan");
        }

        // Validasi reference number jika diubah
        if (isset($data['reference_number']) && $data['reference_number'] !== $transaction['reference_number']) {
            if (!empty($data['reference_number']) && $this->transactionModel->referenceExists($data['reference_number'], $id)) {
                throw new \Exception("Nomor referensi sudah ada");
            }
        }

        // Jika quantity atau tipe transaksi berubah, perlu update stok
        $needStockUpdate = false;
        $oldQuantity = $transaction['quantity'];
        $newQuantity = $data['quantity'] ?? $oldQuantity;
        $oldType = $transaction['transaction_type'];
        $newType = $data['transaction_type'] ?? $oldType;

        if ($oldQuantity != $newQuantity || $oldType != $newType) {
            $needStockUpdate = true;
        }

        try {
            $this->db->beginTransaction();

            if ($needStockUpdate) {
                // Kembalikan stok ke kondisi sebelum transaksi
                if ($oldType === 'in') {
                    $this->productLocationModel->reduceStock(
                        $transaction['product_id'],
                        $transaction['location_id'],
                        $oldQuantity
                    );
                } else {
                    $this->productLocationModel->addStock(
                        $transaction['product_id'],
                        $transaction['location_id'],
                        $oldQuantity
                    );
                }

                // Terapkan stok baru
                if ($newType === 'in') {
                    $this->productLocationModel->addStock(
                        $transaction['product_id'],
                        $transaction['location_id'],
                        $newQuantity
                    );
                } else {
                    // Validasi stok untuk transaksi keluar
                    $currentStock = $this->productLocationModel->getByProductAndLocation(
                        $transaction['product_id'],
                        $transaction['location_id']
                    );
                    
                    $availableStock = $currentStock ? $currentStock['quantity'] : 0;
                    if ($availableStock < $newQuantity) {
                        throw new \Exception("Stok tidak mencukupi. Stok tersedia: {$availableStock}");
                    }

                    $this->productLocationModel->reduceStock(
                        $transaction['product_id'],
                        $transaction['location_id'],
                        $newQuantity
                    );
                }
            }

            // Update transaksi
            $result = $this->transactionModel->update($id, $data);
            if (!$result) {
                throw new \Exception("Gagal mengupdate transaksi");
            }

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Hapus transaksi
     */
    public function deleteTransaction($id)
    {
        // Cek apakah transaksi ada
        $transaction = $this->transactionModel->getById($id);
        if (!$transaction) {
            throw new \Exception("Transaksi tidak ditemukan");
        }

        try {
            $this->db->beginTransaction();

            // Kembalikan stok ke kondisi sebelum transaksi
            if ($transaction['transaction_type'] === 'in') {
                $this->productLocationModel->reduceStock(
                    $transaction['product_id'],
                    $transaction['location_id'],
                    $transaction['quantity']
                );
            } else {
                $this->productLocationModel->addStock(
                    $transaction['product_id'],
                    $transaction['location_id'],
                    $transaction['quantity']
                );
            }

            // Hapus transaksi
            $result = $this->transactionModel->delete($id);
            if (!$result) {
                throw new \Exception("Gagal menghapus transaksi");
            }

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Transaksi stok masuk
     */
    public function stockIn($productId, $locationId, $quantity, $unitPrice = 0, $supplierId = null, $referenceNumber = null, $notes = null, $adminId, $transactionDate = null)
    {
        $data = [
            'transaction_type' => 'in',
            'product_id' => $productId,
            'location_id' => $locationId,
            'supplier_id' => $supplierId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_price' => $quantity * $unitPrice,
            'transaction_date' => $transactionDate ?? date('Y-m-d H:i:s'),
            'reference_number' => $referenceNumber,
            'notes' => $notes,
            'admin_id' => $adminId
        ];

        return $this->createTransaction($data);
    }

    /**
     * Transaksi stok keluar
     */
    public function stockOut($productId, $locationId, $quantity, $unitPrice = 0, $referenceNumber = null, $notes = null, $adminId, $transactionDate = null)
    {
        $data = [
            'transaction_type' => 'out',
            'product_id' => $productId,
            'location_id' => $locationId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_price' => $quantity * $unitPrice,
            'transaction_date' => $transactionDate ?? date('Y-m-d H:i:s'),
            'reference_number' => $referenceNumber,
            'notes' => $notes,
            'admin_id' => $adminId
        ];

        return $this->createTransaction($data);
    }

    /**
     * Mendapatkan laporan transaksi
     */
    public function getTransactionReport($startDate = null, $endDate = null, $type = null, $productId = null, $locationId = null)
    {
        $transactions = [];

        if ($startDate && $endDate) {
            $transactions = $this->transactionModel->getByDateRange($startDate, $endDate, $type);
        } elseif ($productId) {
            $transactions = $this->transactionModel->getByProduct($productId);
        } elseif ($type) {
            $transactions = $this->transactionModel->getByType($type);
        } else {
            $transactions = $this->transactionModel->getAll();
        }

        // Filter berdasarkan lokasi jika diperlukan
        if ($locationId) {
            $transactions = array_filter($transactions, function($transaction) use ($locationId) {
                return $transaction['location_id'] == $locationId;
            });
        }

        return array_values($transactions);
    }

    /**
     * Mendapatkan statistik transaksi
     */
    public function getTransactionStatistics($startDate = null, $endDate = null)
    {
        $statistics = $this->transactionModel->getStatistics($startDate, $endDate);
        
        $result = [
            'total_transactions' => 0,
            'stock_in' => ['count' => 0, 'quantity' => 0, 'value' => 0],
            'stock_out' => ['count' => 0, 'quantity' => 0, 'value' => 0]
        ];

        foreach ($statistics as $stat) {
            $result['total_transactions'] += $stat['total_transactions'];
            
            if ($stat['transaction_type'] === 'in') {
                $result['stock_in'] = [
                    'count' => $stat['total_transactions'],
                    'quantity' => $stat['total_quantity'],
                    'value' => $stat['total_value']
                ];
            } elseif ($stat['transaction_type'] === 'out') {
                $result['stock_out'] = [
                    'count' => $stat['total_transactions'],
                    'quantity' => $stat['total_quantity'],
                    'value' => $stat['total_value']
                ];
            }
        }

        return $result;
    }

    /**
     * Mendapatkan transaksi terbaru
     */
    public function getRecentTransactions($limit = 10)
    {
        return $this->transactionModel->getRecent($limit);
    }

    /**
     * Generate nomor referensi otomatis
     */
    public function generateReferenceNumber($type)
    {
        $prefix = $type === 'in' ? 'IN' : 'OUT';
        $date = date('Ymd');
        $time = date('His');
        
        return "{$prefix}-{$date}-{$time}";
    }

    /**
     * Validasi data transaksi
     */
    private function validateTransactionData($data)
    {
        $requiredFields = ['transaction_type', 'product_id', 'location_id', 'quantity', 'admin_id'];
        
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                throw new \Exception("Field {$field} harus diisi");
            }
        }

        // Validasi tipe transaksi
        if (!in_array($data['transaction_type'], ['in', 'out'])) {
            throw new \Exception("Tipe transaksi harus 'in' atau 'out'");
        }

        // Validasi quantity
        if (!is_numeric($data['quantity']) || $data['quantity'] <= 0) {
            throw new \Exception("Jumlah harus berupa angka positif");
        }

        // Validasi harga
        if (isset($data['unit_price']) && (!is_numeric($data['unit_price']) || $data['unit_price'] < 0)) {
            throw new \Exception("Harga satuan harus berupa angka non-negatif");
        }

        // Validasi tanggal
        if (isset($data['transaction_date']) && !strtotime($data['transaction_date'])) {
            throw new \Exception("Format tanggal tidak valid");
        }
    }
}