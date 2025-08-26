<?php
/**
 * Product Service
 * Service untuk mengelola produk dan stok
 */

namespace StockManagement\Services;

use StockManagement\Models\Product;
use StockManagement\Models\ProductLocation;
use StockManagement\Core\Database;

class ProductService
{
    private $productModel;
    private $productLocationModel;
    private $masterDataService;
    private $db;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->productLocationModel = new ProductLocation();
        $this->masterDataService = new MasterDataService();
        $this->db = Database::getInstance();
    }

    /**
     * Membuat produk baru
     */
    public function createProduct($data)
    {
        // Validasi input wajib
        $this->validateProductData($data);

        // Cek duplikasi kode produk
        if ($this->productModel->codeExists($data['product_code'])) {
            throw new \Exception("Kode produk sudah ada");
        }

        // Validasi referensi master data
        $this->masterDataService->validateProductReferences(
            $data['category_id'],
            $data['supplier_id'] ?? null,
            $data['unit_id']
        );

        // Set default values
        $data['purchase_price'] = $data['purchase_price'] ?? 0;
        $data['selling_price'] = $data['selling_price'] ?? 0;
        $data['min_stock'] = $data['min_stock'] ?? 0;
        $data['max_stock'] = $data['max_stock'] ?? 0;
        $data['reorder_point'] = $data['reorder_point'] ?? 0;
        $data['usage_avg'] = $data['usage_avg'] ?? 0;
        $data['is_active'] = $data['is_active'] ?? 1;

        return $this->productModel->create($data);
    }

    /**
     * Update produk
     */
    public function updateProduct($id, $data)
    {
        // Cek apakah produk ada
        $product = $this->productModel->getById($id);
        if (!$product) {
            throw new \Exception("Produk tidak ditemukan");
        }

        // Validasi kode produk jika diubah
        if (isset($data['product_code']) && $data['product_code'] !== $product['product_code']) {
            if ($this->productModel->codeExists($data['product_code'], $id)) {
                throw new \Exception("Kode produk sudah ada");
            }
        }

        // Validasi referensi master data jika diubah
        if (isset($data['category_id']) || isset($data['supplier_id']) || isset($data['unit_id'])) {
            $this->masterDataService->validateProductReferences(
                $data['category_id'] ?? $product['category_id'],
                $data['supplier_id'] ?? $product['supplier_id'],
                $data['unit_id'] ?? $product['unit_id']
            );
        }

        return $this->productModel->update($id, $data);
    }

    /**
     * Hapus produk
     */
    public function deleteProduct($id, $force = false)
    {
        $product = $this->productModel->getById($id);
        if (!$product) {
            throw new \Exception("Produk tidak ditemukan");
        }

        if ($force) {
            return $this->productModel->forceDelete($id);
        } else {
            return $this->productModel->delete($id);
        }
    }

    /**
     * Mendapatkan detail produk dengan stok
     */
    public function getProductDetail($id)
    {
        $product = $this->productModel->getById($id);
        if (!$product) {
            throw new \Exception("Produk tidak ditemukan");
        }

        // Tambahkan informasi stok
        $product['total_stock'] = $this->productModel->getTotalStock($id);
        $product['stock_locations'] = $this->productModel->getStockByLocation($id);
        $product['stock_status'] = $this->getStockStatus($product);

        return $product;
    }

    /**
     * Mendapatkan status stok produk
     */
    public function getStockStatus($product)
    {
        $totalStock = is_array($product) ? 
            ($product['total_stock'] ?? $this->productModel->getTotalStock($product['product_id'])) :
            $this->productModel->getTotalStock($product);

        if (is_array($product)) {
            $reorderPoint = $product['reorder_point'];
            $maxStock = $product['max_stock'];
        } else {
            $productData = $this->productModel->getById($product);
            $reorderPoint = $productData['reorder_point'];
            $maxStock = $productData['max_stock'];
        }

        if ($totalStock == 0) {
            return 'empty';
        } elseif ($totalStock <= $reorderPoint) {
            return 'low';
        } elseif ($maxStock > 0 && $totalStock > $maxStock) {
            return 'overstock';
        } else {
            return 'normal';
        }
    }

    /**
     * Mendapatkan produk dengan stok rendah
     */
    public function getLowStockProducts()
    {
        $products = $this->productModel->getLowStock();
        
        foreach ($products as &$product) {
            $product['stock_status'] = $this->getStockStatus($product);
        }
        
        return $products;
    }

    /**
     * Mendapatkan produk dengan stok berlebih
     */
    public function getOverStockProducts()
    {
        $products = $this->productModel->getOverStock();
        
        foreach ($products as &$product) {
            $product['stock_status'] = $this->getStockStatus($product);
        }
        
        return $products;
    }

    /**
     * Mendapatkan produk tanpa stok
     */
    public function getEmptyStockProducts()
    {
        return $this->productLocationModel->getEmptyStock();
    }

    /**
     * Transfer stok antar lokasi
     */
    public function transferStock($productId, $fromLocationId, $toLocationId, $quantity, $adminId, $notes = null)
    {
        // Validasi input
        if ($quantity <= 0) {
            throw new \Exception("Jumlah transfer harus lebih dari 0");
        }

        if ($fromLocationId == $toLocationId) {
            throw new \Exception("Lokasi asal dan tujuan tidak boleh sama");
        }

        // Validasi produk dan lokasi
        $product = $this->productModel->getById($productId);
        if (!$product) {
            throw new \Exception("Produk tidak ditemukan");
        }

        $this->masterDataService->validateProductReferences(
            $product['category_id'],
            $product['supplier_id'],
            $product['unit_id'],
            $fromLocationId
        );

        $this->masterDataService->validateProductReferences(
            $product['category_id'],
            $product['supplier_id'],
            $product['unit_id'],
            $toLocationId
        );

        try {
            $this->db->beginTransaction();

            // Transfer stok
            $this->productLocationModel->transferStock($productId, $fromLocationId, $toLocationId, $quantity);

            // Log transaksi keluar dari lokasi asal
            $transactionService = new TransactionService();
            $transactionService->createTransaction([
                'transaction_type' => 'out',
                'product_id' => $productId,
                'location_id' => $fromLocationId,
                'quantity' => $quantity,
                'unit_price' => 0,
                'total_price' => 0,
                'transaction_date' => date('Y-m-d H:i:s'),
                'reference_number' => 'TRF-' . date('YmdHis') . '-OUT',
                'notes' => "Transfer ke lokasi {$toLocationId}. {$notes}",
                'admin_id' => $adminId
            ]);

            // Log transaksi masuk ke lokasi tujuan
            $transactionService->createTransaction([
                'transaction_type' => 'in',
                'product_id' => $productId,
                'location_id' => $toLocationId,
                'quantity' => $quantity,
                'unit_price' => 0,
                'total_price' => 0,
                'transaction_date' => date('Y-m-d H:i:s'),
                'reference_number' => 'TRF-' . date('YmdHis') . '-IN',
                'notes' => "Transfer dari lokasi {$fromLocationId}. {$notes}",
                'admin_id' => $adminId
            ]);

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Pencarian produk dengan filter
     */
    public function searchProducts($keyword = null, $categoryId = null, $supplierId = null, $stockStatus = null)
    {
        $products = [];

        if ($keyword) {
            $products = $this->productModel->search($keyword);
        } elseif ($categoryId) {
            $products = $this->productModel->getByCategory($categoryId);
        } else {
            $products = $this->productModel->getAll();
        }

        // Filter berdasarkan supplier
        if ($supplierId) {
            $products = array_filter($products, function($product) use ($supplierId) {
                return $product['supplier_id'] == $supplierId;
            });
        }

        // Tambahkan informasi stok dan filter berdasarkan status stok
        foreach ($products as &$product) {
            $product['total_stock'] = $this->productModel->getTotalStock($product['product_id']);
            $product['stock_status'] = $this->getStockStatus($product);
        }

        // Filter berdasarkan status stok
        if ($stockStatus) {
            $products = array_filter($products, function($product) use ($stockStatus) {
                return $product['stock_status'] == $stockStatus;
            });
        }

        return array_values($products);
    }

    /**
     * Mendapatkan statistik produk
     */
    public function getProductStatistics()
    {
        $allProducts = $this->productModel->getAll();
        $activeProducts = $this->productModel->getActive();
        $lowStockProducts = $this->getLowStockProducts();
        $overStockProducts = $this->getOverStockProducts();
        $emptyStockProducts = $this->getEmptyStockProducts();

        return [
            'total_products' => count($allProducts),
            'active_products' => count($activeProducts),
            'low_stock_products' => count($lowStockProducts),
            'overstock_products' => count($overStockProducts),
            'empty_stock_products' => count($emptyStockProducts),
            'normal_stock_products' => count($activeProducts) - count($lowStockProducts) - count($overStockProducts) - count($emptyStockProducts)
        ];
    }

    /**
     * Validasi data produk
     */
    private function validateProductData($data, $isUpdate = false)
    {
        $requiredFields = ['product_code', 'product_name', 'category_id', 'unit_id'];
        
        foreach ($requiredFields as $field) {
            if (!$isUpdate && empty($data[$field])) {
                throw new \Exception("Field {$field} harus diisi");
            }
        }

        // Validasi numeric fields
        $numericFields = ['purchase_price', 'selling_price', 'min_stock', 'max_stock', 'reorder_point', 'usage_avg'];
        foreach ($numericFields as $field) {
            if (isset($data[$field]) && !is_numeric($data[$field])) {
                throw new \Exception("Field {$field} harus berupa angka");
            }
        }

        // Validasi harga jual tidak boleh lebih kecil dari harga beli
        if (isset($data['purchase_price']) && isset($data['selling_price'])) {
            if ($data['selling_price'] > 0 && $data['selling_price'] < $data['purchase_price']) {
                throw new \Exception("Harga jual tidak boleh lebih kecil dari harga beli");
            }
        }

        // Validasi min_stock tidak boleh lebih besar dari max_stock
        if (isset($data['min_stock']) && isset($data['max_stock'])) {
            if ($data['max_stock'] > 0 && $data['min_stock'] > $data['max_stock']) {
                throw new \Exception("Stok minimum tidak boleh lebih besar dari stok maksimum");
            }
        }
    }
}