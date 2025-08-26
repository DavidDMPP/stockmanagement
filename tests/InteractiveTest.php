<?php
/**
 * Interactive Test
 * Skrip untuk testing interaktif melalui terminal
 */

require_once __DIR__ . '/../src/autoload.php';

use StockManagement\Services\MasterDataService;
use StockManagement\Services\ProductService;
use StockManagement\Services\TransactionService;
use StockManagement\Services\AnalyticsService;
use StockManagement\Models\Admin;

class InteractiveTest
{
    private $masterDataService;
    private $productService;
    private $transactionService;
    private $analyticsService;
    private $adminModel;

    public function __construct()
    {
        $this->masterDataService = new MasterDataService();
        $this->productService = new ProductService();
        $this->transactionService = new TransactionService();
        $this->analyticsService = new AnalyticsService();
        $this->adminModel = new Admin();
    }

    /**
     * Menjalankan menu utama
     */
    public function run()
    {
        $this->printHeader("STOCK MANAGEMENT SYSTEM - INTERACTIVE TEST");
        
        while (true) {
            $this->showMainMenu();
            $choice = $this->getInput("Pilih menu (1-7, 0 untuk keluar): ");
            
            switch ($choice) {
                case '1':
                    $this->testMasterDataMenu();
                    break;
                case '2':
                    $this->testProductMenu();
                    break;
                case '3':
                    $this->testTransactionMenu();
                    break;
                case '4':
                    $this->testAnalyticsMenu();
                    break;
                case '5':
                    $this->testDatabaseConnection();
                    break;
                case '6':
                    $this->showSystemInfo();
                    break;
                case '7':
                    $this->runQuickTest();
                    break;
                case '0':
                    echo "Terima kasih! Keluar dari program.\n";
                    exit(0);
                default:
                    echo "Pilihan tidak valid!\n\n";
            }
        }
    }

    /**
     * Menampilkan menu utama
     */
    private function showMainMenu()
    {
        echo "\n" . str_repeat("=", 50) . "\n";
        echo "MENU UTAMA\n";
        echo str_repeat("=", 50) . "\n";
        echo "1. Test Master Data Management\n";
        echo "2. Test Product Management\n";
        echo "3. Test Transaction Management\n";
        echo "4. Test Analytics & Forecasting\n";
        echo "5. Test Database Connection\n";
        echo "6. Show System Information\n";
        echo "7. Run Quick Test\n";
        echo "0. Keluar\n";
        echo str_repeat("-", 50) . "\n";
    }

    /**
     * Test Master Data Menu
     */
    private function testMasterDataMenu()
    {
        while (true) {
            echo "\n" . str_repeat("-", 40) . "\n";
            echo "MASTER DATA TEST MENU\n";
            echo str_repeat("-", 40) . "\n";
            echo "1. Test Category CRUD\n";
            echo "2. Test Supplier CRUD\n";
            echo "3. Test Unit CRUD\n";
            echo "4. Test Location CRUD\n";
            echo "5. Test Admin CRUD\n";
            echo "6. Show All Master Data\n";
            echo "0. Kembali ke menu utama\n";
            echo str_repeat("-", 40) . "\n";
            
            $choice = $this->getInput("Pilih menu (0-6): ");
            
            switch ($choice) {
                case '1':
                    $this->testCategoryCRUD();
                    break;
                case '2':
                    $this->testSupplierCRUD();
                    break;
                case '3':
                    $this->testUnitCRUD();
                    break;
                case '4':
                    $this->testLocationCRUD();
                    break;
                case '5':
                    $this->testAdminCRUD();
                    break;
                case '6':
                    $this->showAllMasterData();
                    break;
                case '0':
                    return;
                default:
                    echo "Pilihan tidak valid!\n";
            }
        }
    }

    /**
     * Test Product Menu
     */
    private function testProductMenu()
    {
        while (true) {
            echo "\n" . str_repeat("-", 40) . "\n";
            echo "PRODUCT TEST MENU\n";
            echo str_repeat("-", 40) . "\n";
            echo "1. Create Product\n";
            echo "2. Show All Products\n";
            echo "3. Search Product\n";
            echo "4. Add Stock\n";
            echo "5. Transfer Stock\n";
            echo "6. Show Stock Status\n";
            echo "0. Kembali ke menu utama\n";
            echo str_repeat("-", 40) . "\n";
            
            $choice = $this->getInput("Pilih menu (0-6): ");
            
            switch ($choice) {
                case '1':
                    $this->createProductInteractive();
                    break;
                case '2':
                    $this->showAllProducts();
                    break;
                case '3':
                    $this->searchProductInteractive();
                    break;
                case '4':
                    $this->addStockInteractive();
                    break;
                case '5':
                    $this->transferStockInteractive();
                    break;
                case '6':
                    $this->showStockStatus();
                    break;
                case '0':
                    return;
                default:
                    echo "Pilihan tidak valid!\n";
            }
        }
    }

    /**
     * Test Transaction Menu
     */
    private function testTransactionMenu()
    {
        while (true) {
            echo "\n" . str_repeat("-", 40) . "\n";
            echo "TRANSACTION TEST MENU\n";
            echo str_repeat("-", 40) . "\n";
            echo "1. Stock In Transaction\n";
            echo "2. Stock Out Transaction\n";
            echo "3. Show Transaction History\n";
            echo "4. Transaction Statistics\n";
            echo "5. Generate Reference Number\n";
            echo "0. Kembali ke menu utama\n";
            echo str_repeat("-", 40) . "\n";
            
            $choice = $this->getInput("Pilih menu (0-5): ");
            
            switch ($choice) {
                case '1':
                    $this->stockInInteractive();
                    break;
                case '2':
                    $this->stockOutInteractive();
                    break;
                case '3':
                    $this->showTransactionHistory();
                    break;
                case '4':
                    $this->showTransactionStatistics();
                    break;
                case '5':
                    $this->generateReferenceNumber();
                    break;
                case '0':
                    return;
                default:
                    echo "Pilihan tidak valid!\n";
            }
        }
    }

    /**
     * Test Analytics Menu
     */
    private function testAnalyticsMenu()
    {
        while (true) {
            echo "\n" . str_repeat("-", 40) . "\n";
            echo "ANALYTICS TEST MENU\n";
            echo str_repeat("-", 40) . "\n";
            echo "1. Stock Analysis\n";
            echo "2. Forecast Analysis\n";
            echo "3. ABC Analysis\n";
            echo "4. Reorder Alerts\n";
            echo "5. Stock Movement Analysis\n";
            echo "0. Kembali ke menu utama\n";
            echo str_repeat("-", 40) . "\n";
            
            $choice = $this->getInput("Pilih menu (0-5): ");
            
            switch ($choice) {
                case '1':
                    $this->showStockAnalysis();
                    break;
                case '2':
                    $this->showForecastAnalysis();
                    break;
                case '3':
                    $this->showABCAnalysis();
                    break;
                case '4':
                    $this->showReorderAlerts();
                    break;
                case '5':
                    $this->showStockMovementAnalysis();
                    break;
                case '0':
                    return;
                default:
                    echo "Pilihan tidak valid!\n";
            }
        }
    }

    /**
     * Test Database Connection
     */
    private function testDatabaseConnection()
    {
        echo "\nTesting database connection...\n";
        
        try {
            $db = \StockManagement\Core\Database::getInstance();
            $result = $db->select("SELECT 1 as test, NOW() as current_time");
            
            if ($result && count($result) > 0) {
                echo "✓ Database connection successful!\n";
                echo "Current time: " . $result[0]['current_time'] . "\n";
                
                // Test table existence
                $tables = ['admins', 'categories', 'suppliers', 'units', 'locations', 'products', 'product_locations', 'transactions'];
                echo "\nChecking tables:\n";
                
                foreach ($tables as $table) {
                    try {
                        $result = $db->select("SELECT COUNT(*) as count FROM $table");
                        echo "✓ Table '$table': " . $result[0]['count'] . " records\n";
                    } catch (Exception $e) {
                        echo "✗ Table '$table': Error - " . $e->getMessage() . "\n";
                    }
                }
            } else {
                echo "✗ Database connection failed - no result\n";
            }
        } catch (Exception $e) {
            echo "✗ Database connection failed: " . $e->getMessage() . "\n";
        }
        
        $this->waitForEnter();
    }

    /**
     * Show System Information
     */
    private function showSystemInfo()
    {
        echo "\n" . str_repeat("=", 50) . "\n";
        echo "SYSTEM INFORMATION\n";
        echo str_repeat("=", 50) . "\n";
        echo "PHP Version: " . PHP_VERSION . "\n";
        echo "Operating System: " . PHP_OS . "\n";
        echo "Memory Limit: " . ini_get('memory_limit') . "\n";
        echo "Max Execution Time: " . ini_get('max_execution_time') . "s\n";
        echo "Current Directory: " . getcwd() . "\n";
        echo "Script Directory: " . __DIR__ . "\n";
        
        // Check required extensions
        echo "\nRequired Extensions:\n";
        $extensions = ['pdo', 'pdo_mysql'];
        foreach ($extensions as $ext) {
            $status = extension_loaded($ext) ? "✓ Loaded" : "✗ Not loaded";
            echo "  $ext: $status\n";
        }
        
        $this->waitForEnter();
    }

    /**
     * Run Quick Test
     */
    private function runQuickTest()
    {
        echo "\nRunning quick test...\n";
        
        try {
            // Test database
            $db = \StockManagement\Core\Database::getInstance();
            $db->select("SELECT 1");
            echo "✓ Database connection OK\n";
            
            // Test services instantiation
            $masterData = new MasterDataService();
            echo "✓ MasterDataService OK\n";
            
            $productService = new ProductService();
            echo "✓ ProductService OK\n";
            
            $transactionService = new TransactionService();
            echo "✓ TransactionService OK\n";
            
            $analyticsService = new AnalyticsService();
            echo "✓ AnalyticsService OK\n";
            
            echo "\n✓ All basic tests passed! System is ready.\n";
            
        } catch (Exception $e) {
            echo "✗ Quick test failed: " . $e->getMessage() . "\n";
        }
        
        $this->waitForEnter();
    }

    /**
     * Test Category CRUD
     */
    private function testCategoryCRUD()
    {
        echo "\nTesting Category CRUD...\n";
        
        try {
            // Create
            $name = $this->getInput("Enter category name: ");
            $description = $this->getInput("Enter description (optional): ");
            
            $categoryId = $this->masterDataService->createCategory([
                'name' => $name,
                'description' => $description
            ]);
            
            echo "✓ Category created with ID: $categoryId\n";
            
            // Read
            $category = $this->masterDataService->getCategoryById($categoryId);
            echo "✓ Category retrieved: " . json_encode($category, JSON_PRETTY_PRINT) . "\n";
            
            // Update
            $confirm = $this->getInput("Update category? (y/n): ");
            if (strtolower($confirm) === 'y') {
                $newName = $this->getInput("Enter new name: ");
                $updated = $this->masterDataService->updateCategory($categoryId, ['name' => $newName]);
                echo $updated ? "✓ Category updated\n" : "✗ Update failed\n";
            }
            
            // Delete
            $confirm = $this->getInput("Delete category? (y/n): ");
            if (strtolower($confirm) === 'y') {
                $deleted = $this->masterDataService->deleteCategory($categoryId);
                echo $deleted ? "✓ Category deleted\n" : "✗ Delete failed\n";
            }
            
        } catch (Exception $e) {
            echo "✗ Error: " . $e->getMessage() . "\n";
        }
        
        $this->waitForEnter();
    }

    /**
     * Show All Master Data
     */
    private function showAllMasterData()
    {
        try {
            $masterData = $this->masterDataService->getAllMasterData();
            
            echo "\n" . str_repeat("=", 60) . "\n";
            echo "ALL MASTER DATA\n";
            echo str_repeat("=", 60) . "\n";
            
            foreach ($masterData as $type => $data) {
                echo "\n" . strtoupper($type) . " (" . count($data) . " records):\n";
                echo str_repeat("-", 30) . "\n";
                
                if (empty($data)) {
                    echo "  No data found\n";
                } else {
                    foreach (array_slice($data, 0, 5) as $item) { // Show max 5 items
                        echo "  ID: {$item['id']}, Name: {$item['name']}\n";
                    }
                    if (count($data) > 5) {
                        echo "  ... and " . (count($data) - 5) . " more\n";
                    }
                }
            }
            
        } catch (Exception $e) {
            echo "✗ Error: " . $e->getMessage() . "\n";
        }
        
        $this->waitForEnter();
    }

    /**
     * Show All Products
     */
    private function showAllProducts()
    {
        try {
            $products = $this->productService->getAllProducts();
            
            echo "\n" . str_repeat("=", 80) . "\n";
            echo "ALL PRODUCTS (" . count($products) . " found)\n";
            echo str_repeat("=", 80) . "\n";
            
            if (empty($products)) {
                echo "No products found\n";
            } else {
                printf("%-10s %-20s %-15s %-10s %-10s\n", "ID", "Name", "Code", "Stock", "Status");
                echo str_repeat("-", 80) . "\n";
                
                foreach ($products as $product) {
                    $stock = $this->productService->getProductStock($product['id']);
                    printf("%-10s %-20s %-15s %-10s %-10s\n", 
                        $product['id'],
                        substr($product['name'], 0, 18),
                        $product['code'],
                        $stock['total_stock'],
                        $stock['status']
                    );
                }
            }
            
        } catch (Exception $e) {
            echo "✗ Error: " . $e->getMessage() . "\n";
        }
        
        $this->waitForEnter();
    }

    /**
     * Show Stock Analysis
     */
    private function showStockAnalysis()
    {
        try {
            $analysis = $this->analyticsService->getStockAnalysis();
            
            echo "\n" . str_repeat("=", 50) . "\n";
            echo "STOCK ANALYSIS\n";
            echo str_repeat("=", 50) . "\n";
            echo "Total Products: " . $analysis['total_products'] . "\n";
            echo "Empty Stock: " . $analysis['empty_stock'] . "\n";
            echo "Low Stock: " . $analysis['low_stock'] . "\n";
            echo "Normal Stock: " . $analysis['normal_stock'] . "\n";
            echo "Overstock: " . $analysis['overstock'] . "\n";
            echo "Total Stock Value: Rp " . number_format($analysis['total_stock_value']) . "\n";
            
            // Show products by status
            foreach ($analysis['products_by_status'] as $status => $products) {
                if (!empty($products)) {
                    echo "\n" . strtoupper($status) . " STOCK PRODUCTS:\n";
                    foreach (array_slice($products, 0, 3) as $product) {
                        echo "  - {$product['name']} (Stock: {$product['current_stock']})\n";
                    }
                    if (count($products) > 3) {
                        echo "  ... and " . (count($products) - 3) . " more\n";
                    }
                }
            }
            
        } catch (Exception $e) {
            echo "✗ Error: " . $e->getMessage() . "\n";
        }
        
        $this->waitForEnter();
    }

    /**
     * Utility methods
     */
    private function getInput($prompt)
    {
        echo $prompt;
        return trim(fgets(STDIN));
    }

    private function waitForEnter()
    {
        echo "\nPress Enter to continue...";
        fgets(STDIN);
    }

    private function printHeader($title)
    {
        $length = strlen($title) + 4;
        echo str_repeat("=", $length) . "\n";
        echo "  $title  \n";
        echo str_repeat("=", $length) . "\n";
    }

    // Placeholder methods for other interactive functions
    private function testSupplierCRUD() { echo "Supplier CRUD test - Implementation needed\n"; $this->waitForEnter(); }
    private function testUnitCRUD() { echo "Unit CRUD test - Implementation needed\n"; $this->waitForEnter(); }
    private function testLocationCRUD() { echo "Location CRUD test - Implementation needed\n"; $this->waitForEnter(); }
    private function testAdminCRUD() { echo "Admin CRUD test - Implementation needed\n"; $this->waitForEnter(); }
    private function createProductInteractive() { echo "Create Product - Implementation needed\n"; $this->waitForEnter(); }
    private function searchProductInteractive() { echo "Search Product - Implementation needed\n"; $this->waitForEnter(); }
    private function addStockInteractive() { echo "Add Stock - Implementation needed\n"; $this->waitForEnter(); }
    private function transferStockInteractive() { echo "Transfer Stock - Implementation needed\n"; $this->waitForEnter(); }
    private function showStockStatus() { echo "Stock Status - Implementation needed\n"; $this->waitForEnter(); }
    private function stockInInteractive() { echo "Stock In - Implementation needed\n"; $this->waitForEnter(); }
    private function stockOutInteractive() { echo "Stock Out - Implementation needed\n"; $this->waitForEnter(); }
    private function showTransactionHistory() { echo "Transaction History - Implementation needed\n"; $this->waitForEnter(); }
    private function showTransactionStatistics() { echo "Transaction Statistics - Implementation needed\n"; $this->waitForEnter(); }
    private function generateReferenceNumber() { 
        $refIn = $this->transactionService->generateReferenceNumber('in');
        $refOut = $this->transactionService->generateReferenceNumber('out');
        echo "Generated Reference Numbers:\n";
        echo "Stock In: $refIn\n";
        echo "Stock Out: $refOut\n";
        $this->waitForEnter(); 
    }
    private function showForecastAnalysis() { echo "Forecast Analysis - Implementation needed\n"; $this->waitForEnter(); }
    private function showABCAnalysis() { echo "ABC Analysis - Implementation needed\n"; $this->waitForEnter(); }
    private function showReorderAlerts() { echo "Reorder Alerts - Implementation needed\n"; $this->waitForEnter(); }
    private function showStockMovementAnalysis() { echo "Stock Movement Analysis - Implementation needed\n"; $this->waitForEnter(); }
}

// Jalankan interactive test jika file ini dieksekusi langsung
if (basename(__FILE__) == basename($_SERVER['SCRIPT_NAME'])) {
    $interactiveTest = new InteractiveTest();
    $interactiveTest->run();
}