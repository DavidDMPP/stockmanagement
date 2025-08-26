<?php
/**
 * Test Runner
 * Skrip utama untuk menjalankan semua test melalui terminal
 */

require_once __DIR__ . '/../src/autoload.php';

use StockManagement\Services\MasterDataService;
use StockManagement\Services\ProductService;
use StockManagement\Services\TransactionService;
use StockManagement\Services\AnalyticsService;
use StockManagement\Models\Admin;

class TestRunner
{
    private $masterDataService;
    private $productService;
    private $transactionService;
    private $analyticsService;
    private $adminModel;
    private $testResults = [];
    private $totalTests = 0;
    private $passedTests = 0;

    public function __construct()
    {
        $this->masterDataService = new MasterDataService();
        $this->productService = new ProductService();
        $this->transactionService = new TransactionService();
        $this->analyticsService = new AnalyticsService();
        $this->adminModel = new Admin();
    }

    /**
     * Menjalankan semua test
     */
    public function runAllTests()
    {
        $this->printHeader("STOCK MANAGEMENT SYSTEM - TEST RUNNER");
        
        echo "Memulai pengujian sistem...\n\n";
        
        // Test koneksi database
        $this->testDatabaseConnection();
        
        // Test Master Data
        $this->testMasterData();
        
        // Test Product Management
        $this->testProductManagement();
        
        // Test Transaction Management
        $this->testTransactionManagement();
        
        // Test Analytics
        $this->testAnalytics();
        
        // Tampilkan hasil
        $this->printTestResults();
    }

    /**
     * Test koneksi database
     */
    private function testDatabaseConnection()
    {
        $this->printSection("DATABASE CONNECTION TEST");
        
        try {
            $db = \StockManagement\Core\Database::getInstance();
            $result = $db->select("SELECT 1 as test");
            
            if ($result && count($result) > 0) {
                $this->addTestResult("Database Connection", true, "Koneksi berhasil");
            } else {
                $this->addTestResult("Database Connection", false, "Koneksi gagal - tidak ada hasil");
            }
        } catch (Exception $e) {
            $this->addTestResult("Database Connection", false, "Error: " . $e->getMessage());
        }
    }

    /**
     * Test Master Data Management
     */
    private function testMasterData()
    {
        $this->printSection("MASTER DATA MANAGEMENT TEST");
        
        // Test Category
        $this->testCategory();
        
        // Test Supplier
        $this->testSupplier();
        
        // Test Unit
        $this->testUnit();
        
        // Test Location
        $this->testLocation();
        
        // Test Admin
        $this->testAdmin();
    }

    /**
     * Test Category CRUD
     */
    private function testCategory()
    {
        try {
            // Create
            $categoryId = $this->masterDataService->createCategory([
                'name' => 'Test Category',
                'description' => 'Category untuk testing'
            ]);
            $this->addTestResult("Category Create", $categoryId > 0, "ID: $categoryId");
            
            // Read
            $category = $this->masterDataService->getCategoryById($categoryId);
            $this->addTestResult("Category Read", $category && $category['name'] === 'Test Category', "Data ditemukan");
            
            // Update
            $updated = $this->masterDataService->updateCategory($categoryId, [
                'name' => 'Updated Test Category'
            ]);
            $this->addTestResult("Category Update", $updated, "Update berhasil");
            
            // Delete
            $deleted = $this->masterDataService->deleteCategory($categoryId);
            $this->addTestResult("Category Delete", $deleted, "Delete berhasil");
            
        } catch (Exception $e) {
            $this->addTestResult("Category CRUD", false, "Error: " . $e->getMessage());
        }
    }

    /**
     * Test Supplier CRUD
     */
    private function testSupplier()
    {
        try {
            // Create
            $supplierId = $this->masterDataService->createSupplier([
                'name' => 'Test Supplier',
                'contact_person' => 'John Doe',
                'phone' => '08123456789',
                'email' => 'test@supplier.com',
                'address' => 'Test Address'
            ]);
            $this->addTestResult("Supplier Create", $supplierId > 0, "ID: $supplierId");
            
            // Read
            $supplier = $this->masterDataService->getSupplierById($supplierId);
            $this->addTestResult("Supplier Read", $supplier && $supplier['name'] === 'Test Supplier', "Data ditemukan");
            
            // Update
            $updated = $this->masterDataService->updateSupplier($supplierId, [
                'name' => 'Updated Test Supplier'
            ]);
            $this->addTestResult("Supplier Update", $updated, "Update berhasil");
            
            // Delete
            $deleted = $this->masterDataService->deleteSupplier($supplierId);
            $this->addTestResult("Supplier Delete", $deleted, "Delete berhasil");
            
        } catch (Exception $e) {
            $this->addTestResult("Supplier CRUD", false, "Error: " . $e->getMessage());
        }
    }

    /**
     * Test Unit CRUD
     */
    private function testUnit()
    {
        try {
            // Create
            $unitId = $this->masterDataService->createUnit([
                'name' => 'Test Unit',
                'symbol' => 'TU',
                'description' => 'Unit untuk testing'
            ]);
            $this->addTestResult("Unit Create", $unitId > 0, "ID: $unitId");
            
            // Read
            $unit = $this->masterDataService->getUnitById($unitId);
            $this->addTestResult("Unit Read", $unit && $unit['name'] === 'Test Unit', "Data ditemukan");
            
            // Update
            $updated = $this->masterDataService->updateUnit($unitId, [
                'name' => 'Updated Test Unit'
            ]);
            $this->addTestResult("Unit Update", $updated, "Update berhasil");
            
            // Delete
            $deleted = $this->masterDataService->deleteUnit($unitId);
            $this->addTestResult("Unit Delete", $deleted, "Delete berhasil");
            
        } catch (Exception $e) {
            $this->addTestResult("Unit CRUD", false, "Error: " . $e->getMessage());
        }
    }

    /**
     * Test Location CRUD
     */
    private function testLocation()
    {
        try {
            // Create
            $locationId = $this->masterDataService->createLocation([
                'name' => 'Test Location',
                'code' => 'TL001',
                'description' => 'Location untuk testing'
            ]);
            $this->addTestResult("Location Create", $locationId > 0, "ID: $locationId");
            
            // Read
            $location = $this->masterDataService->getLocationById($locationId);
            $this->addTestResult("Location Read", $location && $location['name'] === 'Test Location', "Data ditemukan");
            
            // Update
            $updated = $this->masterDataService->updateLocation($locationId, [
                'name' => 'Updated Test Location'
            ]);
            $this->addTestResult("Location Update", $updated, "Update berhasil");
            
            // Delete
            $deleted = $this->masterDataService->deleteLocation($locationId);
            $this->addTestResult("Location Delete", $deleted, "Delete berhasil");
            
        } catch (Exception $e) {
            $this->addTestResult("Location CRUD", false, "Error: " . $e->getMessage());
        }
    }

    /**
     * Test Admin CRUD
     */
    private function testAdmin()
    {
        try {
            // Create
            $adminId = $this->adminModel->create([
                'username' => 'testadmin',
                'email' => 'test@admin.com',
                'password' => 'password123',
                'full_name' => 'Test Admin',
                'role' => 'admin'
            ]);
            $this->addTestResult("Admin Create", $adminId > 0, "ID: $adminId");
            
            // Read
            $admin = $this->adminModel->getById($adminId);
            $this->addTestResult("Admin Read", $admin && $admin['username'] === 'testadmin', "Data ditemukan");
            
            // Login Test
            $loginResult = $this->adminModel->verifyLogin('testadmin', 'password123');
            $this->addTestResult("Admin Login", $loginResult !== false, "Login berhasil");
            
            // Update
            $updated = $this->adminModel->update($adminId, [
                'full_name' => 'Updated Test Admin'
            ]);
            $this->addTestResult("Admin Update", $updated, "Update berhasil");
            
            // Delete
            $deleted = $this->adminModel->delete($adminId);
            $this->addTestResult("Admin Delete", $deleted, "Delete berhasil");
            
        } catch (Exception $e) {
            $this->addTestResult("Admin CRUD", false, "Error: " . $e->getMessage());
        }
    }

    /**
     * Test Product Management
     */
    private function testProductManagement()
    {
        $this->printSection("PRODUCT MANAGEMENT TEST");
        
        try {
            // Buat data master yang diperlukan
            $categoryId = $this->masterDataService->createCategory(['name' => 'Test Category Product']);
            $supplierId = $this->masterDataService->createSupplier(['name' => 'Test Supplier Product', 'contact_person' => 'Test', 'phone' => '123']);
            $unitId = $this->masterDataService->createUnit(['name' => 'Test Unit Product', 'symbol' => 'TUP']);
            $locationId = $this->masterDataService->createLocation(['name' => 'Test Location Product', 'code' => 'TLP001']);
            
            // Test Product CRUD
            $productId = $this->productService->createProduct([
                'code' => 'TEST001',
                'name' => 'Test Product',
                'description' => 'Product untuk testing',
                'category_id' => $categoryId,
                'supplier_id' => $supplierId,
                'unit_id' => $unitId,
                'purchase_price' => 10000,
                'selling_price' => 15000,
                'min_stock' => 10,
                'max_stock' => 100,
                'reorder_point' => 20,
                'usage_avg' => 2
            ]);
            $this->addTestResult("Product Create", $productId > 0, "ID: $productId");
            
            // Test Stock Management
            $stockAdded = $this->productService->addStock($productId, $locationId, 50);
            $this->addTestResult("Add Stock", $stockAdded, "Stock ditambahkan");
            
            $stockInfo = $this->productService->getProductStock($productId);
            $this->addTestResult("Get Stock Info", $stockInfo['total_stock'] == 50, "Total stock: " . $stockInfo['total_stock']);
            
            // Test Stock Transfer
            $locationId2 = $this->masterDataService->createLocation(['name' => 'Test Location 2', 'code' => 'TLP002']);
            $adminId = $this->adminModel->create(['username' => 'testadmin2', 'email' => 'test2@admin.com', 'password' => 'pass', 'full_name' => 'Test Admin 2', 'role' => 'admin']);
            
            $transferred = $this->productService->transferStock($productId, $locationId, $locationId2, 20, $adminId);
            $this->addTestResult("Stock Transfer", $transferred, "Transfer berhasil");
            
            // Cleanup
            $this->productService->deleteProduct($productId, true);
            $this->masterDataService->deleteCategory($categoryId, true);
            $this->masterDataService->deleteSupplier($supplierId, true);
            $this->masterDataService->deleteUnit($unitId, true);
            $this->masterDataService->deleteLocation($locationId, true);
            $this->masterDataService->deleteLocation($locationId2, true);
            $this->adminModel->delete($adminId);
            
        } catch (Exception $e) {
            $this->addTestResult("Product Management", false, "Error: " . $e->getMessage());
        }
    }

    /**
     * Test Transaction Management
     */
    private function testTransactionManagement()
    {
        $this->printSection("TRANSACTION MANAGEMENT TEST");
        
        try {
            // Buat data yang diperlukan
            $categoryId = $this->masterDataService->createCategory(['name' => 'Test Category Trans']);
            $supplierId = $this->masterDataService->createSupplier(['name' => 'Test Supplier Trans', 'contact_person' => 'Test', 'phone' => '123']);
            $unitId = $this->masterDataService->createUnit(['name' => 'Test Unit Trans', 'symbol' => 'TUT']);
            $locationId = $this->masterDataService->createLocation(['name' => 'Test Location Trans', 'code' => 'TLT001']);
            $adminId = $this->adminModel->create(['username' => 'testadmintrans', 'email' => 'testtrans@admin.com', 'password' => 'pass', 'full_name' => 'Test Admin Trans', 'role' => 'admin']);
            
            $productId = $this->productService->createProduct([
                'code' => 'TESTTRANS001',
                'name' => 'Test Product Trans',
                'category_id' => $categoryId,
                'supplier_id' => $supplierId,
                'unit_id' => $unitId,
                'purchase_price' => 10000,
                'selling_price' => 15000
            ]);
            
            // Test Stock In
            $transactionInId = $this->transactionService->stockIn(
                $productId, $locationId, 100, 10000, $supplierId, 'REF-IN-001', 'Test stock in', $adminId
            );
            $this->addTestResult("Stock In Transaction", $transactionInId > 0, "Transaction ID: $transactionInId");
            
            // Test Stock Out
            $transactionOutId = $this->transactionService->stockOut(
                $productId, $locationId, 30, 15000, 'REF-OUT-001', 'Test stock out', $adminId
            );
            $this->addTestResult("Stock Out Transaction", $transactionOutId > 0, "Transaction ID: $transactionOutId");
            
            // Test Transaction Report
            $report = $this->transactionService->getTransactionReport();
            $this->addTestResult("Transaction Report", is_array($report) && count($report) >= 2, "Report generated");
            
            // Test Statistics
            $stats = $this->transactionService->getTransactionStatistics();
            $this->addTestResult("Transaction Statistics", isset($stats['total_transactions']), "Statistics generated");
            
            // Cleanup
            $this->productService->deleteProduct($productId, true);
            $this->masterDataService->deleteCategory($categoryId, true);
            $this->masterDataService->deleteSupplier($supplierId, true);
            $this->masterDataService->deleteUnit($unitId, true);
            $this->masterDataService->deleteLocation($locationId, true);
            $this->adminModel->delete($adminId);
            
        } catch (Exception $e) {
            $this->addTestResult("Transaction Management", false, "Error: " . $e->getMessage());
        }
    }

    /**
     * Test Analytics
     */
    private function testAnalytics()
    {
        $this->printSection("ANALYTICS TEST");
        
        try {
            // Test Stock Analysis
            $stockAnalysis = $this->analyticsService->getStockAnalysis();
            $this->addTestResult("Stock Analysis", isset($stockAnalysis['total_products']), "Analysis generated");
            
            // Test Forecast Analysis
            $forecastAnalysis = $this->analyticsService->getForecastAnalysis();
            $this->addTestResult("Forecast Analysis", is_array($forecastAnalysis), "Forecast generated");
            
            // Test ABC Analysis
            $abcAnalysis = $this->analyticsService->getABCAnalysis();
            $this->addTestResult("ABC Analysis", isset($abcAnalysis['categories']), "ABC Analysis generated");
            
            // Test Reorder Alerts
            $reorderAlerts = $this->analyticsService->getReorderAlerts();
            $this->addTestResult("Reorder Alerts", is_array($reorderAlerts), "Reorder alerts generated");
            
        } catch (Exception $e) {
            $this->addTestResult("Analytics", false, "Error: " . $e->getMessage());
        }
    }

    /**
     * Menambahkan hasil test
     */
    private function addTestResult($testName, $passed, $message = '')
    {
        $this->totalTests++;
        if ($passed) {
            $this->passedTests++;
        }
        
        $status = $passed ? "[PASS]" : "[FAIL]";
        $color = $passed ? "\033[32m" : "\033[31m"; // Green for pass, red for fail
        $reset = "\033[0m";
        
        echo sprintf("  %s%s%s %-30s %s\n", $color, $status, $reset, $testName, $message);
        
        $this->testResults[] = [
            'name' => $testName,
            'passed' => $passed,
            'message' => $message
        ];
    }

    /**
     * Menampilkan header
     */
    private function printHeader($title)
    {
        $length = strlen($title) + 4;
        echo str_repeat("=", $length) . "\n";
        echo "  $title  \n";
        echo str_repeat("=", $length) . "\n\n";
    }

    /**
     * Menampilkan section
     */
    private function printSection($title)
    {
        echo "\n" . str_repeat("-", 50) . "\n";
        echo "$title\n";
        echo str_repeat("-", 50) . "\n";
    }

    /**
     * Menampilkan hasil test
     */
    private function printTestResults()
    {
        echo "\n" . str_repeat("=", 60) . "\n";
        echo "TEST RESULTS SUMMARY\n";
        echo str_repeat("=", 60) . "\n";
        
        $successRate = $this->totalTests > 0 ? ($this->passedTests / $this->totalTests) * 100 : 0;
        
        echo "Total Tests: {$this->totalTests}\n";
        echo "Passed: {$this->passedTests}\n";
        echo "Failed: " . ($this->totalTests - $this->passedTests) . "\n";
        echo "Success Rate: " . number_format($successRate, 2) . "%\n";
        
        if ($successRate == 100) {
            echo "\n\033[32m✓ Semua test berhasil! Sistem siap digunakan.\033[0m\n";
        } elseif ($successRate >= 80) {
            echo "\n\033[33m⚠ Sebagian besar test berhasil. Periksa test yang gagal.\033[0m\n";
        } else {
            echo "\n\033[31m✗ Banyak test gagal. Sistem perlu diperbaiki.\033[0m\n";
        }
        
        echo "\n";
    }
}

// Jalankan test jika file ini dieksekusi langsung
if (basename(__FILE__) == basename($_SERVER['SCRIPT_NAME'])) {
    $testRunner = new TestRunner();
    $testRunner->runAllTests();
}
