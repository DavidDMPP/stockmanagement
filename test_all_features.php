<?php
/**
 * Test Script untuk Stock Management System
 * Script ini menguji semua fitur utama sistem
 */

require_once 'config/autoload.php';

use StockManagement\Models\Admin;
use StockManagement\Models\Category;
use StockManagement\Models\Supplier;
use StockManagement\Models\Unit;
use StockManagement\Models\Location;
use StockManagement\Models\Product;
use StockManagement\Models\Transaction;
use StockManagement\Models\ProductLocation;

class StockManagementTester
{
    private $results = [];
    private $testCount = 0;
    private $passCount = 0;

    public function __construct()
    {
        echo "\n=== STOCK MANAGEMENT SYSTEM TEST ===\n";
        echo "Memulai pengujian semua fitur...\n\n";
    }

    private function test($description, $callback)
    {
        $this->testCount++;
        echo "Test #{$this->testCount}: {$description}... ";
        
        try {
            $result = $callback();
            if ($result) {
                echo "✓ PASS\n";
                $this->passCount++;
                $this->results[] = ['test' => $description, 'status' => 'PASS', 'message' => ''];
            } else {
                echo "✗ FAIL\n";
                $this->results[] = ['test' => $description, 'status' => 'FAIL', 'message' => 'Test returned false'];
            }
        } catch (Exception $e) {
            echo "✗ ERROR: " . $e->getMessage() . "\n";
            $this->results[] = ['test' => $description, 'status' => 'ERROR', 'message' => $e->getMessage()];
        }
    }

    public function runAllTests()
    {
        // Test Admin Model
        $this->testAdminModel();
        
        // Test Category Model
        $this->testCategoryModel();
        
        // Test Supplier Model
        $this->testSupplierModel();
        
        // Test Unit Model
        $this->testUnitModel();
        
        // Test Location Model
        $this->testLocationModel();
        
        // Test Product Model
        $this->testProductModel();
        
        // Test Transaction Model
        $this->testTransactionModel();
        
        // Test ProductLocation Model
        $this->testProductLocationModel();
        
        // Test Integration
        $this->testIntegration();
        
        $this->printSummary();
    }

    private function testAdminModel()
    {
        echo "\n--- Testing Admin Model ---\n";
        $admin = new Admin();
        
        $this->test('Admin - Get All', function() use ($admin) {
            $result = $admin->getAll();
            return is_array($result);
        });
        
        $this->test('Admin - Create New', function() use ($admin) {
            $data = [
                'username' => 'test_admin_' . time(),
                'email' => 'test' . time() . '@example.com',
                'password' => 'password123',
                'full_name' => 'Test Admin',
                'role' => 'admin'
            ];
            $result = $admin->create($data);
            return $result !== false;
        });
    }

    private function testCategoryModel()
    {
        echo "\n--- Testing Category Model ---\n";
        $category = new Category();
        
        $this->test('Category - Get All', function() use ($category) {
            $result = $category->getAll();
            return is_array($result);
        });
        
        $this->test('Category - Create New', function() use ($category) {
            $data = [
                'name' => 'Test Category ' . time(),
                'description' => 'Test category description'
            ];
            $result = $category->create($data);
            return $result !== false;
        });
        
        $this->test('Category - Get Product Count', function() use ($category) {
            $result = $category->getProductCount();
            return is_array($result);
        });
    }

    private function testSupplierModel()
    {
        echo "\n--- Testing Supplier Model ---\n";
        $supplier = new Supplier();
        
        $this->test('Supplier - Get All', function() use ($supplier) {
            $result = $supplier->getAll();
            return is_array($result);
        });
        
        $this->test('Supplier - Create New', function() use ($supplier) {
            $data = [
                'code' => 'SUP' . substr(time(), -6),
                'name' => 'Test Supplier ' . time(),
                'phone' => '081234567890',
                'email' => 'supplier' . time() . '@example.com',
                'address' => 'Test Address'
            ];
            $result = $supplier->create($data);
            return $result !== false;
        });
        
        $this->test('Supplier - Search', function() use ($supplier) {
            $result = $supplier->search('Test');
            return is_array($result);
        });
    }

    private function testUnitModel()
    {
        echo "\n--- Testing Unit Model ---\n";
        $unit = new Unit();
        
        $this->test('Unit - Get All', function() use ($unit) {
            $result = $unit->getAll();
            return is_array($result);
        });
        
        $this->test('Unit - Create New', function() use ($unit) {
            $data = [
                'name' => 'Test Unit ' . time(),
                'symbol' => 'TU' . substr(time(), -3)
            ];
            $result = $unit->create($data);
            return $result !== false;
        });
    }

    private function testLocationModel()
    {
        echo "\n--- Testing Location Model ---\n";
        $location = new Location();
        
        $this->test('Location - Get All', function() use ($location) {
            $result = $location->getAll();
            return is_array($result);
        });
        
        $this->test('Location - Create New', function() use ($location) {
            $data = [
                'name' => 'Test Location ' . time(),
                'code' => 'TL' . substr(time(), -3),
                'description' => 'Test location description'
            ];
            $result = $location->create($data);
            return $result !== false;
        });
    }

    private function testProductModel()
    {
        echo "\n--- Testing Product Model ---\n";
        $product = new Product();
        
        $this->test('Product - Get All', function() use ($product) {
            $result = $product->getAll();
            return is_array($result);
        });
        
        // Get existing IDs for foreign keys
        $categories = (new Category())->getAll();
        $suppliers = (new Supplier())->getAll();
        $units = (new Unit())->getAll();
        
        if (!empty($categories) && !empty($suppliers) && !empty($units)) {
            $this->test('Product - Create New', function() use ($product, $categories, $suppliers, $units) {
                $data = [
                    'name' => 'Test Product ' . time(),
                    'code' => 'TP' . substr(time(), -6),
                    'category_id' => $categories[0]['id'],
                    'supplier_id' => $suppliers[0]['id'],
                    'unit_id' => $units[0]['id'],
                    'max_stock' => 100
                ];
                $result = $product->create($data);
                return $result !== false;
            });
        }
        
        $this->test('Product - Search', function() use ($product) {
            $result = $product->search('Test');
            return is_array($result);
        });
        
        $this->test('Product - Get Low Stock', function() use ($product) {
            $result = $product->getLowStock();
            return is_array($result);
        });
    }

    private function testTransactionModel()
    {
        echo "\n--- Testing Transaction Model ---\n";
        $transaction = new Transaction();
        
        $this->test('Transaction - Get All', function() use ($transaction) {
            $result = $transaction->getAll();
            return is_array($result);
        });
        
        $this->test('Transaction - Get Statistics', function() use ($transaction) {
            $result = $transaction->getStatistics();
            return is_array($result);
        });
        
        $this->test('Transaction - Get By Type', function() use ($transaction) {
            $result = $transaction->getByType('IN');
            return is_array($result);
        });
    }

    private function testProductLocationModel()
    {
        echo "\n--- Testing ProductLocation Model ---\n";
        $productLocation = new ProductLocation();
        
        $this->test('ProductLocation - Get All', function() use ($productLocation) {
            $result = $productLocation->getAll();
            return is_array($result);
        });
    }

    private function testIntegration()
    {
        echo "\n--- Testing Integration ---\n";
        
        $this->test('Database Connection', function() {
            $db = \StockManagement\Core\Database::getInstance();
            $result = $db->select("SELECT 1 as test");
            return !empty($result) && $result[0]['test'] == 1;
        });
        
        $this->test('All Models Instantiation', function() {
            $models = [
                new Admin(),
                new Category(),
                new Supplier(),
                new Unit(),
                new Location(),
                new Product(),
                new Transaction(),
                new ProductLocation()
            ];
            return count($models) == 8;
        });
    }

    private function printSummary()
    {
        echo "\n\n=== TEST SUMMARY ===\n";
        echo "Total Tests: {$this->testCount}\n";
        echo "Passed: {$this->passCount}\n";
        echo "Failed: " . ($this->testCount - $this->passCount) . "\n";
        echo "Success Rate: " . round(($this->passCount / $this->testCount) * 100, 2) . "%\n";
        
        echo "\n--- Detailed Results ---\n";
        foreach ($this->results as $result) {
            $status = $result['status'] == 'PASS' ? '✓' : '✗';
            echo "{$status} {$result['test']} - {$result['status']}";
            if (!empty($result['message'])) {
                echo " ({$result['message']})";
            }
            echo "\n";
        }
        
        if ($this->passCount == $this->testCount) {
            echo "\n🎉 All tests passed! System is ready for use.\n";
        } else {
            echo "\n⚠️  Some tests failed. Please check the issues above.\n";
        }
    }
}

// Jalankan semua test
try {
    $tester = new StockManagementTester();
    $tester->runAllTests();
} catch (Exception $e) {
    echo "\nFatal Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}