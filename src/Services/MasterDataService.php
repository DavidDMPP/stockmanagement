<?php
/**
 * Master Data Service
 * Service untuk mengelola master data (kategori, supplier, unit, lokasi)
 */

namespace StockManagement\Services;

use StockManagement\Models\Category;
use StockManagement\Models\Supplier;
use StockManagement\Models\Unit;
use StockManagement\Models\Location;
use StockManagement\Core\Database;

class MasterDataService
{
    private $categoryModel;
    private $supplierModel;
    private $unitModel;
    private $locationModel;
    private $db;

    public function __construct()
    {
        $this->categoryModel = new Category();
        $this->supplierModel = new Supplier();
        $this->unitModel = new Unit();
        $this->locationModel = new Location();
        $this->db = Database::getInstance();
    }

    // ========== CATEGORY MANAGEMENT ==========

    /**
     * Membuat kategori baru
     */
    public function createCategory($data)
    {
        // Validasi input
        if (empty($data['category_name'])) {
            throw new \Exception("Nama kategori harus diisi");
        }

        // Cek duplikasi nama
        if ($this->categoryModel->nameExists($data['category_name'])) {
            throw new \Exception("Nama kategori sudah ada");
        }

        return $this->categoryModel->create($data);
    }

    /**
     * Update kategori
     */
    public function updateCategory($id, $data)
    {
        // Cek apakah kategori ada
        $category = $this->categoryModel->getById($id);
        if (!$category) {
            throw new \Exception("Kategori tidak ditemukan");
        }

        // Validasi nama jika diubah
        if (isset($data['category_name']) && $data['category_name'] !== $category['category_name']) {
            if ($this->categoryModel->nameExists($data['category_name'], $id)) {
                throw new \Exception("Nama kategori sudah ada");
            }
        }

        return $this->categoryModel->update($id, $data);
    }

    /**
     * Hapus kategori
     */
    public function deleteCategory($id, $force = false)
    {
        $category = $this->categoryModel->getById($id);
        if (!$category) {
            throw new \Exception("Kategori tidak ditemukan");
        }

        if ($force) {
            return $this->categoryModel->forceDelete($id);
        } else {
            return $this->categoryModel->delete($id);
        }
    }

    // ========== SUPPLIER MANAGEMENT ==========

    /**
     * Membuat supplier baru
     */
    public function createSupplier($data)
    {
        // Validasi input
        if (empty($data['supplier_name'])) {
            throw new \Exception("Nama supplier harus diisi");
        }

        // Cek duplikasi nama
        if ($this->supplierModel->nameExists($data['supplier_name'])) {
            throw new \Exception("Nama supplier sudah ada");
        }

        return $this->supplierModel->create($data);
    }

    /**
     * Update supplier
     */
    public function updateSupplier($id, $data)
    {
        // Cek apakah supplier ada
        $supplier = $this->supplierModel->getById($id);
        if (!$supplier) {
            throw new \Exception("Supplier tidak ditemukan");
        }

        // Validasi nama jika diubah
        if (isset($data['supplier_name']) && $data['supplier_name'] !== $supplier['supplier_name']) {
            if ($this->supplierModel->nameExists($data['supplier_name'], $id)) {
                throw new \Exception("Nama supplier sudah ada");
            }
        }

        return $this->supplierModel->update($id, $data);
    }

    /**
     * Hapus supplier
     */
    public function deleteSupplier($id, $force = false)
    {
        $supplier = $this->supplierModel->getById($id);
        if (!$supplier) {
            throw new \Exception("Supplier tidak ditemukan");
        }

        if ($force) {
            return $this->supplierModel->forceDelete($id);
        } else {
            return $this->supplierModel->delete($id);
        }
    }

    // ========== UNIT MANAGEMENT ==========

    /**
     * Membuat unit baru
     */
    public function createUnit($data)
    {
        // Validasi input
        if (empty($data['unit_name'])) {
            throw new \Exception("Nama unit harus diisi");
        }

        // Cek duplikasi nama
        if ($this->unitModel->nameExists($data['unit_name'])) {
            throw new \Exception("Nama unit sudah ada");
        }

        // Cek duplikasi simbol jika ada
        if (!empty($data['unit_symbol']) && $this->unitModel->symbolExists($data['unit_symbol'])) {
            throw new \Exception("Simbol unit sudah ada");
        }

        return $this->unitModel->create($data);
    }

    /**
     * Update unit
     */
    public function updateUnit($id, $data)
    {
        // Cek apakah unit ada
        $unit = $this->unitModel->getById($id);
        if (!$unit) {
            throw new \Exception("Unit tidak ditemukan");
        }

        // Validasi nama jika diubah
        if (isset($data['unit_name']) && $data['unit_name'] !== $unit['unit_name']) {
            if ($this->unitModel->nameExists($data['unit_name'], $id)) {
                throw new \Exception("Nama unit sudah ada");
            }
        }

        // Validasi simbol jika diubah
        if (isset($data['unit_symbol']) && $data['unit_symbol'] !== $unit['unit_symbol']) {
            if (!empty($data['unit_symbol']) && $this->unitModel->symbolExists($data['unit_symbol'], $id)) {
                throw new \Exception("Simbol unit sudah ada");
            }
        }

        return $this->unitModel->update($id, $data);
    }

    /**
     * Hapus unit
     */
    public function deleteUnit($id, $force = false)
    {
        $unit = $this->unitModel->getById($id);
        if (!$unit) {
            throw new \Exception("Unit tidak ditemukan");
        }

        if ($force) {
            return $this->unitModel->forceDelete($id);
        } else {
            return $this->unitModel->delete($id);
        }
    }

    // ========== LOCATION MANAGEMENT ==========

    /**
     * Membuat lokasi baru
     */
    public function createLocation($data)
    {
        // Validasi input
        if (empty($data['location_name'])) {
            throw new \Exception("Nama lokasi harus diisi");
        }

        // Cek duplikasi nama
        if ($this->locationModel->nameExists($data['location_name'])) {
            throw new \Exception("Nama lokasi sudah ada");
        }

        // Cek duplikasi kode jika ada
        if (!empty($data['location_code']) && $this->locationModel->codeExists($data['location_code'])) {
            throw new \Exception("Kode lokasi sudah ada");
        }

        return $this->locationModel->create($data);
    }

    /**
     * Update lokasi
     */
    public function updateLocation($id, $data)
    {
        // Cek apakah lokasi ada
        $location = $this->locationModel->getById($id);
        if (!$location) {
            throw new \Exception("Lokasi tidak ditemukan");
        }

        // Validasi nama jika diubah
        if (isset($data['location_name']) && $data['location_name'] !== $location['location_name']) {
            if ($this->locationModel->nameExists($data['location_name'], $id)) {
                throw new \Exception("Nama lokasi sudah ada");
            }
        }

        // Validasi kode jika diubah
        if (isset($data['location_code']) && $data['location_code'] !== $location['location_code']) {
            if (!empty($data['location_code']) && $this->locationModel->codeExists($data['location_code'], $id)) {
                throw new \Exception("Kode lokasi sudah ada");
            }
        }

        return $this->locationModel->update($id, $data);
    }

    /**
     * Hapus lokasi
     */
    public function deleteLocation($id, $force = false)
    {
        $location = $this->locationModel->getById($id);
        if (!$location) {
            throw new \Exception("Lokasi tidak ditemukan");
        }

        if ($force) {
            return $this->locationModel->forceDelete($id);
        } else {
            return $this->locationModel->delete($id);
        }
    }

    // ========== UTILITY METHODS ==========

    /**
     * Mendapatkan semua master data untuk dropdown/select
     */
    public function getAllMasterData()
    {
        return [
            'categories' => $this->categoryModel->getActive(),
            'suppliers' => $this->supplierModel->getActive(),
            'units' => $this->unitModel->getActive(),
            'locations' => $this->locationModel->getActive()
        ];
    }

    /**
     * Mendapatkan statistik master data
     */
    public function getMasterDataStatistics()
    {
        return [
            'categories' => [
                'total' => count($this->categoryModel->getAll()),
                'active' => count($this->categoryModel->getActive()),
                'with_products' => $this->categoryModel->getProductCount()
            ],
            'suppliers' => [
                'total' => count($this->supplierModel->getAll()),
                'active' => count($this->supplierModel->getActive()),
                'with_products' => $this->supplierModel->getProductCount()
            ],
            'units' => [
                'total' => count($this->unitModel->getAll()),
                'active' => count($this->unitModel->getActive()),
                'with_products' => $this->unitModel->getProductCount()
            ],
            'locations' => [
                'total' => count($this->locationModel->getAll()),
                'active' => count($this->locationModel->getActive()),
                'with_products' => $this->locationModel->getProductCount()
            ]
        ];
    }

    /**
     * Validasi referensi master data untuk produk
     */
    public function validateProductReferences($categoryId, $supplierId = null, $unitId, $locationId = null)
    {
        $errors = [];

        // Validasi kategori
        if (!$this->categoryModel->getById($categoryId)) {
            $errors[] = "Kategori tidak valid";
        }

        // Validasi supplier (opsional)
        if ($supplierId && !$this->supplierModel->getById($supplierId)) {
            $errors[] = "Supplier tidak valid";
        }

        // Validasi unit
        if (!$this->unitModel->getById($unitId)) {
            $errors[] = "Unit tidak valid";
        }

        // Validasi lokasi (opsional)
        if ($locationId && !$this->locationModel->getById($locationId)) {
            $errors[] = "Lokasi tidak valid";
        }

        if (!empty($errors)) {
            throw new \Exception(implode(', ', $errors));
        }

        return true;
    }
}