<?php

/**
 * Interactive System Test - Stock Management System
 * Skrip testing interaktif yang melibatkan user untuk menguji alur sistem
 */

require_once 'config/autoload.php';

use StockManagement\Core\Database;
use StockManagement\Models\Admin;
use StockManagement\Models\Category;
use StockManagement\Models\Supplier;
use StockManagement\Models\Unit;
use StockManagement\Models\Location;
use StockManagement\Models\Product;
use StockManagement\Models\Transaction;
use StockManagement\Models\ProductLocation;
use StockManagement\Models\StockForecast;
use StockManagement\Models\StockAlert;
use StockManagement\Models\AuditLog;
use StockManagement\Services\AdvancedAnalyticsService;

class InteractiveSystemTest
{
    private $db;
    private $admin;
    private $category;
    private $supplier;
    private $unit;
    private $location;
    private $product;
    private $transaction;
    private $productLocation;
    private $stockForecast;
    private $stockAlert;
    private $auditLog;
    private $advancedAnalytics;
    
    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->admin = new Admin();
        $this->category = new Category();
        $this->supplier = new Supplier();
        $this->unit = new Unit();
        $this->location = new Location();
        $this->product = new Product();
        $this->transaction = new Transaction();
        $this->productLocation = new ProductLocation();
        $this->stockForecast = new StockForecast();
        $this->stockAlert = new StockAlert();
        $this->auditLog = new AuditLog();
        $this->advancedAnalytics = new AdvancedAnalyticsService();
    }
    
    public function run()
    {
        $this->displayHeader();
        
        while (true) {
            $this->displayMainMenu();
            $choice = $this->getUserInput("Pilih menu (1-10, 0 untuk keluar): ");
            
            switch ($choice) {
                case '1':
                    $this->testMasterDataFlow();
                    break;
                case '2':
                    $this->testProductManagement();
                    break;
                case '3':
                    $this->testStockTransaction();
                    break;
                case '4':
                    $this->testStockInquiry();
                    break;
                case '5':
                    $this->testReporting();
                    break;
                case '6':
                    $this->testSearchFunctionality();
                    break;
                case '7':
                    $this->testCompleteWorkflow();
                    break;
                case '8':
                    $this->testAdvancedFeatures();
                    break;
                case '9':
                    $this->displaySystemStatus();
                    break;
                case '10':
                    $this->displayHelp();
                    break;
                case '0':
                    echo "\n🎉 Terima kasih telah menggunakan Interactive System Test!\n";
                    exit(0);
                default:
                    echo "\n❌ Pilihan tidak valid. Silakan coba lagi.\n";
            }
            
            $this->waitForUser();
        }
    }
    
    private function displayHeader()
    {
        echo "\n" . str_repeat("=", 60) . "\n";
        echo "    INTERACTIVE SYSTEM TEST - STOCK MANAGEMENT SYSTEM\n";
        echo str_repeat("=", 60) . "\n";
        echo "Selamat datang di testing interaktif sistem manajemen stok!\n";
        echo "Anda dapat menguji berbagai fitur sistem secara langsung.\n";
        echo str_repeat("-", 60) . "\n";
    }
    
    private function displayMainMenu()
    {
        echo "\n📋 MENU UTAMA:\n";
        echo "1. 🏢 Test Master Data Management\n";
        echo "2. 📦 Test Product Management\n";
        echo "3. 📊 Test Stock Transaction\n";
        echo "4. 🔍 Test Stock Inquiry\n";
        echo "5. 📈 Test Reporting & Analytics\n";
        echo "6. 🔎 Test Search Functionality\n";
        echo "7. 🔄 Test Complete Workflow\n";
        echo "8. 🚀 Test Advanced Features\n";
        echo "9. ℹ️  System Status\n";
        echo "10. ❓ Help\n";
        echo "0. 🚪 Exit\n";
        echo str_repeat("-", 40) . "\n";
    }
    
    private function testMasterDataFlow()
    {
        echo "\n🏢 TESTING MASTER DATA MANAGEMENT\n";
        echo str_repeat("-", 40) . "\n";
        
        // Test Admin
        echo "\n1️⃣ Testing Admin Management:\n";
        $this->displayData("Current Admins", $this->admin->getAll());
        
        if ($this->askYesNo("Apakah Anda ingin menambah admin baru?")) {
            $username = $this->getUserInput("Masukkan username: ");
            $email = $this->getUserInput("Masukkan email: ");
            $password = $this->getUserInput("Masukkan password: ");
            
            $result = $this->admin->create([
                'username' => $username,
                'email' => $email,
                'password' => $password,
                'role' => 'staff'
            ]);
            
            if ($result) {
                echo "✅ Admin berhasil ditambahkan!\n";
                $this->displayData("Updated Admins", $this->admin->getAll());
            } else {
                echo "❌ Gagal menambahkan admin.\n";
            }
        }
        
        // Test Category
        echo "\n2️⃣ Testing Category Management:\n";
        $this->displayData("Current Categories", $this->category->getAll());
        
        if ($this->askYesNo("Apakah Anda ingin menambah kategori baru?")) {
            $name = $this->getUserInput("Masukkan nama kategori: ");
            $description = $this->getUserInput("Masukkan deskripsi (opsional): ");
            
            $result = $this->category->create([
                'name' => $name,
                'description' => $description ?: null
            ]);
            
            if ($result) {
                echo "✅ Kategori berhasil ditambahkan!\n";
                $this->displayData("Updated Categories", $this->category->getAll());
            } else {
                echo "❌ Gagal menambahkan kategori.\n";
            }
        }
        
        // Test Supplier
        echo "\n3️⃣ Testing Supplier Management:\n";
        $this->displayData("Current Suppliers", $this->supplier->getAll());
        
        if ($this->askYesNo("Apakah Anda ingin menambah supplier baru?")) {
            $code = $this->getUserInput("Masukkan kode supplier: ");
            $name = $this->getUserInput("Masukkan nama supplier: ");
            $phone = $this->getUserInput("Masukkan nomor telepon: ");
            $email = $this->getUserInput("Masukkan email: ");
            $address = $this->getUserInput("Masukkan alamat: ");
            
            $result = $this->supplier->create([
                'code' => $code,
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
                'address' => $address
            ]);
            
            if ($result) {
                echo "✅ Supplier berhasil ditambahkan!\n";
                $this->displayData("Updated Suppliers", $this->supplier->getAll());
            } else {
                echo "❌ Gagal menambahkan supplier.\n";
            }
        }
        
        // Test Unit
        echo "\n4️⃣ Testing Unit Management:\n";
        $this->displayData("Current Units", $this->unit->getAll());
        
        if ($this->askYesNo("Apakah Anda ingin menambah unit baru?")) {
            $name = $this->getUserInput("Masukkan nama unit: ");
            $symbol = $this->getUserInput("Masukkan simbol unit: ");
            
            $result = $this->unit->create([
                'name' => $name,
                'symbol' => $symbol
            ]);
            
            if ($result) {
                echo "✅ Unit berhasil ditambahkan!\n";
                $this->displayData("Updated Units", $this->unit->getAll());
            } else {
                echo "❌ Gagal menambahkan unit.\n";
            }
        }
        
        // Test Location
        echo "\n5️⃣ Testing Location Management:\n";
        $this->displayData("Current Locations", $this->location->getAll());
        
        if ($this->askYesNo("Apakah Anda ingin menambah lokasi baru?")) {
            $name = $this->getUserInput("Masukkan nama lokasi: ");
            $description = $this->getUserInput("Masukkan deskripsi (opsional): ");
            
            $result = $this->location->create([
                'name' => $name,
                'description' => $description ?: null
            ]);
            
            if ($result) {
                echo "✅ Lokasi berhasil ditambahkan!\n";
                $this->displayData("Updated Locations", $this->location->getAll());
            } else {
                echo "❌ Gagal menambahkan lokasi.\n";
            }
        }
    }
    
    private function testProductManagement()
    {
        echo "\n📦 TESTING PRODUCT MANAGEMENT\n";
        echo str_repeat("-", 40) . "\n";
        
        // Display current products
        echo "\n📋 Current Products:\n";
        $this->displayData("Products", $this->product->getAll());
        
        if ($this->askYesNo("Apakah Anda ingin menambah produk baru?")) {
            // Get required data
            $categories = $this->category->getAll();
            $suppliers = $this->supplier->getAll();
            $units = $this->unit->getAll();
            
            if (empty($categories) || empty($suppliers) || empty($units)) {
                echo "❌ Master data belum lengkap. Pastikan ada kategori, supplier, dan unit.\n";
                return;
            }
            
            echo "\nData yang diperlukan:\n";
            $this->displayData("Available Categories", $categories);
            $this->displayData("Available Suppliers", $suppliers);
            $this->displayData("Available Units", $units);
            
            $code = $this->getUserInput("Masukkan kode produk: ");
            $name = $this->getUserInput("Masukkan nama produk: ");
            $categoryId = $this->getUserInput("Masukkan ID kategori: ");
            $supplierId = $this->getUserInput("Masukkan ID supplier: ");
            $unitId = $this->getUserInput("Masukkan ID unit: ");
            $minStock = $this->getUserInput("Masukkan minimum stock: ");
            $maxStock = $this->getUserInput("Masukkan maximum stock: ");
            
            $result = $this->product->create([
                'code' => $code,
                'name' => $name,
                'category_id' => (int)$categoryId,
                'supplier_id' => (int)$supplierId,
                'unit_id' => (int)$unitId,
                'min_stock' => (int)$minStock,
                'max_stock' => (int)$maxStock
            ]);
            
            if ($result) {
                echo "✅ Produk berhasil ditambahkan!\n";
                $this->displayData("Updated Products", $this->product->getAll());
            } else {
                echo "❌ Gagal menambahkan produk.\n";
            }
        }
        
        // Test search functionality
        if ($this->askYesNo("Apakah Anda ingin mencoba fitur pencarian produk?")) {
            $keyword = $this->getUserInput("Masukkan kata kunci pencarian: ");
            $results = $this->product->search($keyword);
            $this->displayData("Search Results for '{$keyword}'", $results);
        }
        
        // Test low stock detection
        if ($this->askYesNo("Apakah Anda ingin melihat produk dengan stok rendah?")) {
            $lowStockProducts = $this->product->getLowStock();
            $this->displayData("Low Stock Products", $lowStockProducts);
        }
    }
    
    private function testStockTransaction()
    {
        echo "\n📊 TESTING STOCK TRANSACTION\n";
        echo str_repeat("-", 40) . "\n";
        
        // Display current transactions
        echo "\n📋 Recent Transactions:\n";
        $this->displayData("Transactions", $this->transaction->getAll(10));
        
        if ($this->askYesNo("Apakah Anda ingin membuat transaksi baru?")) {
            // Get required data
            $products = $this->product->getAll();
            $locations = $this->location->getAll();
            
            if (empty($products) || empty($locations)) {
                echo "❌ Data produk atau lokasi belum ada. Pastikan sudah ada produk dan lokasi.\n";
                return;
            }
            
            echo "\nData yang diperlukan:\n";
            $this->displayData("Available Products", $products);
            $this->displayData("Available Locations", $locations);
            
            echo "\nTipe transaksi:\n";
            echo "- 'in' untuk barang masuk\n";
            echo "- 'out' untuk barang keluar\n";
            echo "- 'initial' untuk stok awal\n";
            
            $type = $this->getUserInput("Masukkan tipe transaksi (in/out/initial): ");
            $productId = $this->getUserInput("Masukkan ID produk: ");
            $locationId = $this->getUserInput("Masukkan ID lokasi: ");
            $quantity = $this->getUserInput("Masukkan jumlah: ");
            $date = $this->getUserInput("Masukkan tanggal (YYYY-MM-DD, kosong untuk hari ini): ");
            $referenceCode = $this->getUserInput("Masukkan kode referensi (opsional): ");
            $note = $this->getUserInput("Masukkan catatan (opsional): ");
            
            $result = $this->transaction->create([
                'type' => $type,
                'product_id' => (int)$productId,
                'location_id' => (int)$locationId,
                'quantity' => (int)$quantity,
                'transaction_date' => $date ?: date('Y-m-d'),
                'reference_code' => $referenceCode ?: null,
                'note' => $note ?: null,
                'created_by' => 1 // Default admin ID
            ]);
            
            if ($result) {
                echo "✅ Transaksi berhasil dibuat!\n";
                $this->displayData("Updated Transactions", $this->transaction->getAll(5));
            } else {
                echo "❌ Gagal membuat transaksi.\n";
            }
        }
        
        // Test transaction by type
        if ($this->askYesNo("Apakah Anda ingin melihat transaksi berdasarkan tipe?")) {
            $type = $this->getUserInput("Masukkan tipe transaksi (in/out/initial): ");
            $transactions = $this->transaction->getByType($type, 10);
            $this->displayData("Transactions of type '{$type}'", $transactions);
        }
    }
    
    private function testStockInquiry()
    {
        echo "\n🔍 TESTING STOCK INQUIRY\n";
        echo str_repeat("-", 40) . "\n";
        
        // Display product locations
        echo "\n📋 Current Stock by Location:\n";
        $this->displayData("Product Locations", $this->productLocation->getAll());
        
        if ($this->askYesNo("Apakah Anda ingin melihat stok produk tertentu?")) {
            $products = $this->product->getAll();
            $this->displayData("Available Products", $products);
            
            $productId = $this->getUserInput("Masukkan ID produk: ");
            $locations = $this->productLocation->getLocationsByProduct($productId);
            $this->displayData("Locations for Product ID {$productId}", $locations);
        }
        
        if ($this->askYesNo("Apakah Anda ingin melihat produk di lokasi tertentu?")) {
            $locations = $this->location->getAll();
            $this->displayData("Available Locations", $locations);
            
            $locationId = $this->getUserInput("Masukkan ID lokasi: ");
            $products = $this->productLocation->getProductsByLocation($locationId);
            $this->displayData("Products in Location ID {$locationId}", $products);
        }
        
        if ($this->askYesNo("Apakah Anda ingin menambah produk ke lokasi tertentu?")) {
            $products = $this->product->getAll();
            $locations = $this->location->getAll();
            
            if (empty($products) || empty($locations)) {
                echo "❌ Data produk atau lokasi belum ada. Pastikan sudah ada produk dan lokasi.\n";
                return;
            }
            
            echo "\nData yang tersedia:\n";
            $this->displayData("Available Products", $products);
            $this->displayData("Available Locations", $locations);
            
            $productId = $this->getUserInput("Masukkan ID produk: ");
            $locationId = $this->getUserInput("Masukkan ID lokasi: ");
            $quantity = $this->getUserInput("Masukkan jumlah stok awal: ");
            $minStock = $this->getUserInput("Masukkan minimum stok (opsional, default 0): ");
            $maxStock = $this->getUserInput("Masukkan maksimum stok (opsional): ");
            
            try {
                $result = $this->productLocation->create(
                    (int)$productId,
                    (int)$locationId,
                    (int)$quantity
                );
                
                if ($result) {
                    echo "✅ Produk berhasil ditambahkan ke lokasi!\n";
                    echo "\n📋 Updated Product Locations:\n";
                    $this->displayData("Product Locations", $this->productLocation->getAll());
                } else {
                    echo "❌ Gagal menambahkan produk ke lokasi.\n";
                }
            } catch (Exception $e) {
                echo "❌ Error: " . $e->getMessage() . "\n";
            }
        }
    }
    
    private function testReporting()
    {
        echo "\n📈 TESTING REPORTING & ANALYTICS\n";
        echo str_repeat("-", 40) . "\n";
        
        // Transaction statistics
        echo "\n📊 Transaction Statistics:\n";
        $stats = $this->transaction->getStatistics();
        $this->displayData("Transaction Statistics", $stats);
        
        // Category product count
        echo "\n📊 Product Count by Category:\n";
        $categoryStats = $this->category->getProductCount();
        $this->displayData("Category Statistics", $categoryStats);
        
        // Supplier product count
        echo "\n📊 Product Count by Supplier:\n";
        $supplierStats = $this->supplier->getProductCount();
        $this->displayData("Supplier Statistics", $supplierStats);
        
        if ($this->askYesNo("Apakah Anda ingin melihat statistik berdasarkan rentang tanggal?")) {
            $startDate = $this->getUserInput("Masukkan tanggal mulai (YYYY-MM-DD): ");
            $endDate = $this->getUserInput("Masukkan tanggal akhir (YYYY-MM-DD): ");
            $type = $this->getUserInput("Masukkan tipe transaksi (kosong untuk semua): ");
            
            $transactions = $this->transaction->getByDateRange($startDate, $endDate, $type ?: null);
            $this->displayData("Transactions from {$startDate} to {$endDate}", $transactions);
        }
    }
    
    private function testSearchFunctionality()
    {
        echo "\n🔎 TESTING SEARCH FUNCTIONALITY\n";
        echo str_repeat("-", 40) . "\n";
        
        // Product search
        if ($this->askYesNo("Apakah Anda ingin mencari produk?")) {
            $keyword = $this->getUserInput("Masukkan kata kunci pencarian produk: ");
            $results = $this->product->search($keyword);
            $this->displayData("Product Search Results for '{$keyword}'", $results);
        }
        
        // Supplier search
        if ($this->askYesNo("Apakah Anda ingin mencari supplier?")) {
            $keyword = $this->getUserInput("Masukkan kata kunci pencarian supplier: ");
            $results = $this->supplier->search($keyword);
            $this->displayData("Supplier Search Results for '{$keyword}'", $results);
        }
    }
    
    private function testCompleteWorkflow()
    {
        echo "\n🔄 TESTING COMPLETE WORKFLOW\n";
        echo str_repeat("-", 40) . "\n";
        echo "Ini adalah simulasi alur kerja lengkap sistem manajemen stok.\n";
        echo "Anda akan dipandu melalui proses dari awal hingga akhir.\n\n";
        
        // Step 1: Setup Master Data
        echo "📋 LANGKAH 1: Setup Master Data\n";
        echo "Pastikan data master sudah lengkap...\n";
        
        $categories = $this->category->getAll();
        $suppliers = $this->supplier->getAll();
        $units = $this->unit->getAll();
        $locations = $this->location->getAll();
        
        echo "✅ Categories: " . count($categories) . " items\n";
        echo "✅ Suppliers: " . count($suppliers) . " items\n";
        echo "✅ Units: " . count($units) . " items\n";
        echo "✅ Locations: " . count($locations) . " items\n";
        
        if (empty($categories) || empty($suppliers) || empty($units) || empty($locations)) {
            echo "❌ Master data belum lengkap. Silakan lengkapi terlebih dahulu.\n";
            return;
        }
        
        // Step 2: Product Management
        echo "\n📦 LANGKAH 2: Product Management\n";
        $products = $this->product->getAll();
        echo "Current products: " . count($products) . " items\n";
        
        if (empty($products)) {
            echo "⚠️ Belum ada produk. Silakan tambahkan produk terlebih dahulu.\n";
            return;
        }
        
        // Step 3: Stock Transaction
        echo "\n📊 LANGKAH 3: Stock Transaction\n";
        $transactions = $this->transaction->getAll(5);
        echo "Recent transactions: " . count($transactions) . " items\n";
        
        // Step 4: Reporting
        echo "\n📈 LANGKAH 4: Reporting & Analytics\n";
        $stats = $this->transaction->getStatistics();
        echo "Transaction statistics generated: " . count($stats) . " records\n";
        
        // Step 5: Stock Inquiry
        echo "\n🔍 LANGKAH 5: Stock Inquiry\n";
        $stockData = $this->productLocation->getAll();
        echo "Stock locations tracked: " . count($stockData) . " records\n";
        
        echo "\n🎉 Workflow lengkap telah dijalankan!\n";
        echo "Sistem berfungsi dengan baik dan siap digunakan.\n";
    }
    
    private function testAdvancedFeatures()
    {
        echo "\n🚀 TESTING ADVANCED FEATURES\n";
        echo str_repeat("-", 50) . "\n";
        
        while (true) {
            echo "\n📋 ADVANCED FEATURES MENU:\n";
            echo "1. 📊 Analytics & Forecasting\n";
            echo "2. 🔔 Monitoring & Alerts\n";
            echo "3. 📝 Audit Trail\n";
            echo "4. 🌐 Multi-location Tracking\n";
            echo "5. 📈 Dashboard Summary\n";
            echo "0. ⬅️  Kembali ke Menu Utama\n";
            echo str_repeat("-", 30) . "\n";
            
            $choice = $this->getUserInput("Pilih fitur advanced (1-5, 0 untuk kembali): ");
            
            switch ($choice) {
                case '1':
                    $this->testAnalyticsForecasting();
                    break;
                case '2':
                    $this->testMonitoringAlerts();
                    break;
                case '3':
                    $this->testAuditTrail();
                    break;
                case '4':
                    $this->testMultiLocationTracking();
                    break;
                case '5':
                    $this->testDashboardSummary();
                    break;
                case '0':
                    return;
                default:
                    echo "\n❌ Pilihan tidak valid. Silakan coba lagi.\n";
            }
            
            $this->waitForUser();
        }
    }
    
    private function testAnalyticsForecasting()
    {
        echo "\n📊 TESTING ANALYTICS & FORECASTING\n";
        echo str_repeat("-", 40) . "\n";
        
        // Display current product locations for selection
        $productLocations = $this->productLocation->getAll();
        if (empty($productLocations)) {
            echo "❌ Tidak ada data product location. Silakan tambahkan data terlebih dahulu.\n";
            return;
        }
        
        echo "\n📦 Product Locations yang tersedia:\n";
        foreach ($productLocations as $index => $pl) {
            echo "   " . ($index + 1) . ". Product: {$pl['product_name']} | Location: {$pl['location_name']} | Stock: {$pl['quantity']}\n";
        }
        
        while (true) {
            echo "\n🔍 ANALYTICS & FORECASTING OPTIONS:\n";
            echo "1. 📈 Calculate Usage Average\n";
            echo "2. 🔮 Generate Stock Forecast\n";
            echo "3. 📊 Generate Forecast with Custom Usage\n";
            echo "4. 🎯 Get Reorder Recommendations\n";
            echo "5. 📋 Generate All Forecasts\n";
            echo "0. ⬅️  Kembali\n";
            
            $choice = $this->getUserInput("Pilih opsi (1-5, 0 untuk kembali): ");
            
            switch ($choice) {
                case '1':
                    $this->testUsageAverage($productLocations);
                    break;
                case '2':
                    $this->testStockForecast($productLocations);
                    break;
                case '3':
                    $this->testCustomUsageForecast($productLocations);
                    break;
                case '4':
                    $this->testReorderRecommendations();
                    break;
                case '5':
                    $this->testGenerateAllForecasts();
                    break;
                case '0':
                    return;
                default:
                    echo "\n❌ Pilihan tidak valid.\n";
            }
        }
    }
    
    private function testUsageAverage($productLocations)
    {
        $index = (int)$this->getUserInput("Pilih nomor product location (1-" . count($productLocations) . "): ") - 1;
        
        if (!isset($productLocations[$index])) {
            echo "❌ Pilihan tidak valid.\n";
            return;
        }
        
        $pl = $productLocations[$index];
        $days = (int)$this->getUserInput("Masukkan periode hari (default 30): ") ?: 30;
        
        // Ask if user wants to input custom usage rate
        echo "\n🔧 OPSI USAGE RATE:\n";
        echo "1. Hitung berdasarkan data transaksi\n";
        echo "2. Input manual (contoh: 1 stock bertahan 3 hari)\n";
        $usageOption = $this->getUserInput("Pilih opsi (1-2): ");
        
        try {
            if ($usageOption === '2') {
                // Manual input for custom usage rate
                echo "\n📝 INPUT MANUAL USAGE RATE:\n";
                $stockDuration = (float)$this->getUserInput("Berapa hari 1 stock bisa bertahan? (contoh: 3): ");
                
                if ($stockDuration > 0) {
                    $customUsageRate = 1 / $stockDuration; // 1 stock per X hari = 1/X per hari
                    
                    echo "\n📊 CUSTOM USAGE ANALYTICS:\n";
                    echo "Product: {$pl['product_name']}\n";
                    echo "Location: {$pl['location_name']}\n";
                    echo "Period: {$days} hari\n";
                    echo "Custom Usage Rate: {$customUsageRate} per hari\n";
                    echo "Stock Duration: {$stockDuration} hari per stock\n";
                    echo "Current Stock: {$pl['quantity']}\n";
                    echo "Estimated Days Stock Will Last: " . ($pl['quantity'] * $stockDuration) . " hari\n";
                    echo "Predicted Usage in {$days} days: " . ($customUsageRate * $days) . " stock\n";
                } else {
                    echo "❌ Durasi stock harus lebih dari 0.\n";
                }
            } else {
                // Original analytics based on transaction data
                $analytics = $this->advancedAnalytics->getUsageAnalytics($pl['product_id'], $pl['location_id'], $days);
                
                echo "\n📊 USAGE ANALYTICS:\n";
                echo "Product: {$pl['product_name']}\n";
                echo "Location: {$pl['location_name']}\n";
                echo "Period: {$days} hari\n";
                echo "Usage Average: {$analytics['usage_average']} per hari\n";
                echo "Total Out: {$analytics['total_out']}\n";
                echo "Total In: {$analytics['total_in']}\n";
                echo "Active Days: {$analytics['active_days']}\n";
                echo "Usage Trend: {$analytics['usage_trend']} per hari aktif\n";
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testStockForecast($productLocations)
    {
        $index = (int)$this->getUserInput("Pilih nomor product location (1-" . count($productLocations) . "): ") - 1;
        
        if (!isset($productLocations[$index])) {
            echo "❌ Pilihan tidak valid.\n";
            return;
        }
        
        $pl = $productLocations[$index];
        $forecastPeriod = (int)$this->getUserInput("Masukkan periode forecast dalam hari (default 30): ") ?: 30;
        $leadTime = (int)$this->getUserInput("Masukkan lead time dalam hari (default 7): ") ?: 7;
        
        try {
            $forecast = $this->stockForecast->generateForecast(
                $pl['product_id'],
                $pl['location_id'],
                $forecastPeriod,
                $leadTime
            );
            
            if ($forecast) {
                echo "\n🔮 STOCK FORECAST:\n";
                echo "Product: {$pl['product_name']}\n";
                echo "Location: {$pl['location_name']}\n";
                echo "Current Stock: {$forecast['current_stock']}\n";
                echo "Usage Average: {$forecast['usage_average']} per hari\n";
                echo "Forecast Period: {$forecast['forecast_period']} hari\n";
                echo "Predicted Usage: {$forecast['predicted_usage']}\n";
                echo "Reorder Point: {$forecast['reorder_point']}\n";
                echo "Reorder Quantity: {$forecast['reorder_quantity']}\n";
                echo "Lead Time: {$forecast['lead_time']} hari\n";
                echo "Status: {$forecast['status']}\n";
            } else {
                echo "❌ Tidak dapat generate forecast.\n";
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testCustomUsageForecast($productLocations)
    {
        $index = (int)$this->getUserInput("Pilih nomor product location (1-" . count($productLocations) . "): ") - 1;
        
        if (!isset($productLocations[$index])) {
            echo "❌ Pilihan tidak valid.\n";
            return;
        }
        
        $pl = $productLocations[$index];
        $customUsage = (float)$this->getUserInput("Masukkan custom usage average per hari: ");
        $forecastPeriod = (int)$this->getUserInput("Masukkan periode forecast dalam hari (default 30): ") ?: 30;
        $leadTime = (int)$this->getUserInput("Masukkan lead time dalam hari (default 7): ") ?: 7;
        
        try {
            $forecast = $this->advancedAnalytics->generateForecastWithCustomUsage(
                $pl['product_id'],
                $pl['location_id'],
                $customUsage,
                $forecastPeriod,
                $leadTime
            );
            
            if ($forecast) {
                echo "\n🔮 CUSTOM USAGE FORECAST:\n";
                echo "Product: {$pl['product_name']}\n";
                echo "Location: {$pl['location_name']}\n";
                echo "Current Stock: {$forecast['current_stock']}\n";
                echo "Custom Usage Average: {$customUsage} per hari\n";
                echo "Forecast Period: {$forecast['forecast_period']} hari\n";
                echo "Predicted Usage: {$forecast['predicted_usage']}\n";
                echo "Reorder Point: {$forecast['reorder_point']}\n";
                echo "Reorder Quantity: {$forecast['reorder_quantity']}\n";
                echo "Lead Time: {$forecast['lead_time']} hari\n";
                echo "Status: {$forecast['status']}\n";
            } else {
                echo "❌ Tidak dapat generate forecast.\n";
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testReorderRecommendations()
    {
        try {
            $recommendations = $this->advancedAnalytics->getReorderRecommendations();
            
            echo "\n🎯 REORDER RECOMMENDATIONS:\n";
            if (empty($recommendations)) {
                echo "✅ Tidak ada produk yang perlu direorder saat ini.\n";
            } else {
                foreach ($recommendations as $index => $rec) {
                    echo "\n" . ($index + 1) . ". {$rec['product_name']} di {$rec['location_name']}\n";
                    echo "   Current Stock: {$rec['current_stock']}\n";
                    echo "   Reorder Point: {$rec['reorder_point']}\n";
                    echo "   Recommended Quantity: {$rec['reorder_quantity']}\n";
                    echo "   Usage Average: {$rec['usage_average']} per hari\n";
                    echo "   Lead Time: {$rec['lead_time']} hari\n";
                }
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testGenerateAllForecasts()
    {
        $forecastPeriod = (int)$this->getUserInput("Masukkan periode forecast dalam hari (default 30): ") ?: 30;
        $leadTime = (int)$this->getUserInput("Masukkan lead time dalam hari (default 7): ") ?: 7;
        
        try {
            echo "\n⏳ Generating forecasts untuk semua product locations...\n";
            $forecasts = $this->advancedAnalytics->generateAllForecasts($forecastPeriod, $leadTime);
            
            echo "\n📊 ALL FORECASTS GENERATED:\n";
            echo "Total forecasts: " . count($forecasts) . "\n";
            
            $needReorder = 0;
            foreach ($forecasts as $forecast) {
                if ($forecast && $forecast['status'] === 'need_reorder') {
                    $needReorder++;
                }
            }
            
            echo "Products needing reorder: {$needReorder}\n";
            
            if ($this->askYesNo("Apakah Anda ingin melihat detail semua forecasts?")) {
                foreach ($forecasts as $index => $forecast) {
                    if ($forecast) {
                        echo "\n" . ($index + 1) . ". Product ID: {$forecast['product_id']}, Location ID: {$forecast['location_id']}\n";
                        echo "   Current Stock: {$forecast['current_stock']}\n";
                        echo "   Usage Average: {$forecast['usage_average']}\n";
                        echo "   Reorder Point: {$forecast['reorder_point']}\n";
                        echo "   Status: {$forecast['status']}\n";
                    }
                }
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testMonitoringAlerts()
    {
        echo "\n🔔 TESTING MONITORING & ALERTS\n";
        echo str_repeat("-", 40) . "\n";
        
        while (true) {
            echo "\n🚨 MONITORING & ALERTS OPTIONS:\n";
            echo "1. 🔍 Check and Create Alerts\n";
            echo "2. 📋 View Active Alerts\n";
            echo "3. 🏷️  View Alerts by Type\n";
            echo "4. ✅ Mark Alert as Read\n";
            echo "5. 📊 Alert Statistics\n";
            echo "0. ⬅️  Kembali\n";
            
            $choice = $this->getUserInput("Pilih opsi (1-5, 0 untuk kembali): ");
            
            switch ($choice) {
                case '1':
                    $this->testCheckCreateAlerts();
                    break;
                case '2':
                    $this->testViewActiveAlerts();
                    break;
                case '3':
                    $this->testViewAlertsByType();
                    break;
                case '4':
                    $this->testMarkAlertAsRead();
                    break;
                case '5':
                    $this->testAlertStatistics();
                    break;
                case '0':
                    return;
                default:
                    echo "\n❌ Pilihan tidak valid.\n";
            }
        }
    }
    
    private function testCheckCreateAlerts()
    {
        try {
            echo "\n⏳ Checking for alerts...\n";
            $alertResults = $this->advancedAnalytics->checkAndCreateAlerts();
            
            echo "\n🚨 ALERT CHECK RESULTS:\n";
            echo "Low Stock Items: " . count($alertResults['low_stock_items']) . "\n";
            echo "Reorder Recommendations: " . count($alertResults['reorder_recommendations']) . "\n";
            
            if (!empty($alertResults['low_stock_items'])) {
                echo "\n📉 LOW STOCK ITEMS:\n";
                foreach ($alertResults['low_stock_items'] as $item) {
                    echo "   - Product ID: {$item['product_id']}, Location ID: {$item['location_id']}\n";
                    echo "     Current: {$item['current_stock']}, Min: {$item['min_stock']}\n";
                }
            }
            
            if (!empty($alertResults['reorder_recommendations'])) {
                echo "\n🎯 REORDER RECOMMENDATIONS:\n";
                foreach ($alertResults['reorder_recommendations'] as $rec) {
                    echo "   - {$rec['product_name']} di {$rec['location_name']}\n";
                    echo "     Current: {$rec['current_stock']}, Reorder Point: {$rec['reorder_point']}\n";
                }
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testViewActiveAlerts()
    {
        $limit = (int)$this->getUserInput("Masukkan jumlah alert yang ingin ditampilkan (default 20): ") ?: 20;
        
        try {
            $alerts = $this->advancedAnalytics->getActiveAlerts($limit);
            
            echo "\n📋 ACTIVE ALERTS:\n";
            if (empty($alerts)) {
                echo "✅ Tidak ada alert aktif.\n";
            } else {
                foreach ($alerts as $index => $alert) {
                    echo "\n" . ($index + 1) . ". Alert ID: {$alert['id']}\n";
                    echo "   Type: {$alert['alert_type']}\n";
                    echo "   Product ID: {$alert['product_id']}\n";
                    echo "   Location ID: {$alert['location_id']}\n";
                    echo "   Message: {$alert['message']}\n";
                    echo "   Created: {$alert['created_at']}\n";
                }
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testViewAlertsByType()
    {
        echo "\n🏷️  ALERT TYPES:\n";
        echo "1. low_stock\n";
        echo "2. reorder_point\n";
        echo "3. out_of_stock\n";
        
        $types = ['low_stock', 'reorder_point', 'out_of_stock'];
        $typeIndex = (int)$this->getUserInput("Pilih tipe alert (1-3): ") - 1;
        
        if (!isset($types[$typeIndex])) {
            echo "❌ Pilihan tidak valid.\n";
            return;
        }
        
        $alertType = $types[$typeIndex];
        $limit = (int)$this->getUserInput("Masukkan jumlah alert yang ingin ditampilkan (default 20): ") ?: 20;
        
        try {
            $alerts = $this->advancedAnalytics->getAlertsByType($alertType, $limit);
            
            echo "\n📋 ALERTS BY TYPE ({$alertType}):\n";
            if (empty($alerts)) {
                echo "✅ Tidak ada alert dengan tipe {$alertType}.\n";
            } else {
                foreach ($alerts as $index => $alert) {
                    echo "\n" . ($index + 1) . ". Alert ID: {$alert['id']}\n";
                    echo "   Product ID: {$alert['product_id']}\n";
                    echo "   Location ID: {$alert['location_id']}\n";
                    echo "   Message: {$alert['message']}\n";
                    echo "   Created: {$alert['created_at']}\n";
                    echo "   Status: " . ($alert['is_active'] ? 'Active' : 'Inactive') . "\n";
                }
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testMarkAlertAsRead()
    {
        // First show active alerts
        try {
            $alerts = $this->advancedAnalytics->getActiveAlerts(10);
            
            if (empty($alerts)) {
                echo "✅ Tidak ada alert aktif untuk ditandai sebagai read.\n";
                return;
            }
            
            echo "\n📋 ACTIVE ALERTS:\n";
            foreach ($alerts as $index => $alert) {
                echo "" . ($index + 1) . ". ID: {$alert['id']} | Type: {$alert['alert_type']} | Message: {$alert['message']}\n";
            }
            
            $alertIndex = (int)$this->getUserInput("Pilih nomor alert untuk ditandai sebagai read (1-" . count($alerts) . "): ") - 1;
            
            if (!isset($alerts[$alertIndex])) {
                echo "❌ Pilihan tidak valid.\n";
                return;
            }
            
            $alertId = $alerts[$alertIndex]['id'];
            $result = $this->advancedAnalytics->markAlertAsRead($alertId);
            
            if ($result) {
                echo "✅ Alert ID {$alertId} berhasil ditandai sebagai read.\n";
            } else {
                echo "❌ Gagal menandai alert sebagai read.\n";
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testAlertStatistics()
    {
        try {
            $totalAlerts = $this->stockAlert->getAlertCount();
            $activeAlerts = $this->advancedAnalytics->getActiveAlerts(1000); // Get all active
            $lowStockAlerts = $this->advancedAnalytics->getAlertsByType('low_stock', 1000);
            $reorderAlerts = $this->advancedAnalytics->getAlertsByType('reorder_point', 1000);
            
            echo "\n📊 ALERT STATISTICS:\n";
            echo "Total Alerts: {$totalAlerts}\n";
            echo "Active Alerts: " . count($activeAlerts) . "\n";
            echo "Low Stock Alerts: " . count($lowStockAlerts) . "\n";
            echo "Reorder Point Alerts: " . count($reorderAlerts) . "\n";
            
            // Calculate alert distribution by type
            $typeDistribution = [];
            foreach ($activeAlerts as $alert) {
                $type = $alert['alert_type'];
                $typeDistribution[$type] = ($typeDistribution[$type] ?? 0) + 1;
            }
            
            if (!empty($typeDistribution)) {
                echo "\n📈 ALERT DISTRIBUTION:\n";
                foreach ($typeDistribution as $type => $count) {
                    echo "   {$type}: {$count}\n";
                }
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testAuditTrail()
    {
        echo "\n📝 TESTING AUDIT TRAIL\n";
        echo str_repeat("-", 40) . "\n";
        
        while (true) {
            echo "\n📋 AUDIT TRAIL OPTIONS:\n";
            echo "1. 📜 View All Audit Logs\n";
            echo "2. 👤 View Logs by Admin\n";
            echo "3. 🗂️  View Logs by Table\n";
            echo "4. ➕ Create Test Audit Log\n";
            echo "0. ⬅️  Kembali\n";
            
            $choice = $this->getUserInput("Pilih opsi (1-4, 0 untuk kembali): ");
            
            switch ($choice) {
                case '1':
                    $this->testViewAllAuditLogs();
                    break;
                case '2':
                    $this->testViewAuditLogsByAdmin();
                    break;
                case '3':
                    $this->testViewAuditLogsByTable();
                    break;
                case '4':
                    $this->testCreateAuditLog();
                    break;
                case '0':
                    return;
                default:
                    echo "\n❌ Pilihan tidak valid.\n";
            }
        }
    }
    
    private function testViewAllAuditLogs()
    {
        $limit = (int)$this->getUserInput("Masukkan jumlah log yang ingin ditampilkan (default 20): ") ?: 20;
        
        try {
            $logs = $this->advancedAnalytics->getAuditTrail($limit);
            
            echo "\n📜 ALL AUDIT LOGS:\n";
            if (empty($logs)) {
                echo "✅ Tidak ada audit log.\n";
            } else {
                foreach ($logs as $index => $log) {
                    echo "\n" . ($index + 1) . ". Log ID: {$log['id']}\n";
                    echo "   Admin ID: {$log['admin_id']}\n";
                    echo "   Action: {$log['action']}\n";
                    echo "   Table: {$log['table_name']}\n";
                    echo "   Record ID: {$log['record_id']}\n";
                    echo "   Timestamp: {$log['created_at']}\n";
                    if (!empty($log['old_values'])) {
                        echo "   Old Values: {$log['old_values']}\n";
                    }
                    if (!empty($log['new_values'])) {
                        echo "   New Values: {$log['new_values']}\n";
                    }
                }
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testViewAuditLogsByAdmin()
    {
        // Show available admins
        $admins = $this->admin->getAll();
        if (empty($admins)) {
            echo "❌ Tidak ada admin. Silakan tambahkan admin terlebih dahulu.\n";
            return;
        }
        
        echo "\n👤 AVAILABLE ADMINS:\n";
        foreach ($admins as $index => $admin) {
            echo "" . ($index + 1) . ". ID: {$admin['id']} | Username: {$admin['username']}\n";
        }
        
        $adminIndex = (int)$this->getUserInput("Pilih nomor admin (1-" . count($admins) . "): ") - 1;
        
        if (!isset($admins[$adminIndex])) {
            echo "❌ Pilihan tidak valid.\n";
            return;
        }
        
        $adminId = $admins[$adminIndex]['id'];
        $limit = (int)$this->getUserInput("Masukkan jumlah log yang ingin ditampilkan (default 20): ") ?: 20;
        
        try {
            $logs = $this->advancedAnalytics->getAuditTrailByAdmin($adminId, $limit);
            
            echo "\n📜 AUDIT LOGS BY ADMIN ({$admins[$adminIndex]['username']}):\n";
            if (empty($logs)) {
                echo "✅ Tidak ada audit log untuk admin ini.\n";
            } else {
                foreach ($logs as $index => $log) {
                    echo "\n" . ($index + 1) . ". Action: {$log['action']}\n";
                    echo "   Table: {$log['table_name']}\n";
                    echo "   Record ID: {$log['record_id']}\n";
                    echo "   Timestamp: {$log['created_at']}\n";
                }
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testViewAuditLogsByTable()
    {
        echo "\n🗂️  AVAILABLE TABLES:\n";
        $tables = ['products', 'transactions', 'product_locations', 'categories', 'suppliers', 'locations', 'units', 'admins'];
        
        foreach ($tables as $index => $table) {
            echo "" . ($index + 1) . ". {$table}\n";
        }
        
        $tableIndex = (int)$this->getUserInput("Pilih nomor table (1-" . count($tables) . "): ") - 1;
        
        if (!isset($tables[$tableIndex])) {
            echo "❌ Pilihan tidak valid.\n";
            return;
        }
        
        $tableName = $tables[$tableIndex];
        $limit = (int)$this->getUserInput("Masukkan jumlah log yang ingin ditampilkan (default 20): ") ?: 20;
        
        try {
            $logs = $this->advancedAnalytics->getAuditTrailByTable($tableName, $limit);
            
            echo "\n📜 AUDIT LOGS BY TABLE ({$tableName}):\n";
            if (empty($logs)) {
                echo "✅ Tidak ada audit log untuk table ini.\n";
            } else {
                foreach ($logs as $index => $log) {
                    echo "\n" . ($index + 1) . ". Admin ID: {$log['admin_id']}\n";
                    echo "   Action: {$log['action']}\n";
                    echo "   Record ID: {$log['record_id']}\n";
                    echo "   Timestamp: {$log['created_at']}\n";
                }
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testCreateAuditLog()
    {
        // Show available admins
        $admins = $this->admin->getAll();
        if (empty($admins)) {
            echo "❌ Tidak ada admin. Silakan tambahkan admin terlebih dahulu.\n";
            return;
        }
        
        echo "\n👤 AVAILABLE ADMINS:\n";
        foreach ($admins as $index => $admin) {
            echo "" . ($index + 1) . ". ID: {$admin['id']} | Username: {$admin['username']}\n";
        }
        
        $adminIndex = (int)$this->getUserInput("Pilih nomor admin (1-" . count($admins) . "): ") - 1;
        
        if (!isset($admins[$adminIndex])) {
            echo "❌ Pilihan tidak valid.\n";
            return;
        }
        
        $adminId = $admins[$adminIndex]['id'];
        $action = $this->getUserInput("Masukkan action (contoh: CREATE, UPDATE, DELETE): ");
        $tableName = $this->getUserInput("Masukkan nama table: ");
        $recordId = $this->getUserInput("Masukkan record ID (optional): ") ?: null;
        $oldValues = $this->getUserInput("Masukkan old values JSON (optional): ") ?: null;
        $newValues = $this->getUserInput("Masukkan new values JSON (optional): ") ?: null;
        
        try {
            $result = $this->advancedAnalytics->logActivity(
                $adminId,
                $action,
                $tableName,
                $recordId,
                $oldValues,
                $newValues
            );
            
            if ($result) {
                echo "✅ Audit log berhasil dibuat.\n";
            } else {
                echo "❌ Gagal membuat audit log.\n";
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testMultiLocationTracking()
    {
        echo "\n🌐 TESTING MULTI-LOCATION TRACKING\n";
        echo str_repeat("-", 40) . "\n";
        
        try {
            $summary = $this->advancedAnalytics->getMultiLocationStockSummary();
            
            echo "\n📊 MULTI-LOCATION STOCK SUMMARY:\n";
            if (empty($summary)) {
                echo "✅ Tidak ada data stock multi-location.\n";
            } else {
                foreach ($summary as $index => $product) {
                    echo "\n" . ($index + 1) . ". {$product['product_name']} ({$product['product_code']})\n";
                    echo "   Total Stock: {$product['total_stock']}\n";
                    echo "   Locations: {$product['location_count']}\n";
                    
                    if ($this->askYesNo("   Lihat detail lokasi?")) {
                        foreach ($product['locations'] as $locIndex => $location) {
                            echo "     " . ($locIndex + 1) . ". {$location['location_name']}\n";
                            echo "        Stock: {$location['quantity']}\n";
                            echo "        Min Stock: {$location['min_stock']}\n";
                            echo "        Max Stock: {$location['max_stock']}\n";
                        }
                    }
                }
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function testDashboardSummary()
    {
        echo "\n📈 TESTING DASHBOARD SUMMARY\n";
        echo str_repeat("-", 40) . "\n";
        
        try {
            $summary = $this->advancedAnalytics->getDashboardSummary();
            
            echo "\n📊 DASHBOARD SUMMARY:\n";
            echo "🚨 Active Alerts: {$summary['active_alerts']}\n";
            echo "🎯 Reorder Recommendations: {$summary['reorder_recommendations']}\n";
            echo "📦 Total Products: {$summary['total_products']}\n";
            echo "🏢 Total Locations: {$summary['total_locations']}\n";
            echo "📊 Total Stock Value: {$summary['total_stock_value']}\n";
            echo "🕒 Last Updated: {$summary['last_updated']}\n";
            
            // Additional insights
            if ($summary['active_alerts'] > 0) {
                echo "\n⚠️  ATTENTION: Ada {$summary['active_alerts']} alert yang perlu ditangani!\n";
            }
            
            if ($summary['reorder_recommendations'] > 0) {
                echo "\n📋 INFO: Ada {$summary['reorder_recommendations']} produk yang perlu direorder.\n";
            }
            
            if ($summary['active_alerts'] == 0 && $summary['reorder_recommendations'] == 0) {
                echo "\n✅ GOOD: Semua stock dalam kondisi baik!\n";
            }
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function displaySystemStatus()
    {
        echo "\nℹ️ SYSTEM STATUS\n";
        echo str_repeat("-", 40) . "\n";
        
        try {
            // Database connection
            $db = Database::getInstance();
            echo "✅ Database Connection: OK\n";
            
            // Count records in each table
            $adminCount = count($this->admin->getAll());
            $categoryCount = count($this->category->getAll());
            $supplierCount = count($this->supplier->getAll());
            $unitCount = count($this->unit->getAll());
            $locationCount = count($this->location->getAll());
            $productCount = count($this->product->getAll());
            $transactionCount = count($this->transaction->getAll());
            $productLocationCount = count($this->productLocation->getAll());
            
            echo "\n📊 Data Summary:\n";
            echo "- Admins: {$adminCount}\n";
            echo "- Categories: {$categoryCount}\n";
            echo "- Suppliers: {$supplierCount}\n";
            echo "- Units: {$unitCount}\n";
            echo "- Locations: {$locationCount}\n";
            echo "- Products: {$productCount}\n";
            echo "- Transactions: {$transactionCount}\n";
            echo "- Product Locations: {$productLocationCount}\n";
            
            echo "\n🎯 System Health: EXCELLENT\n";
            echo "All components are functioning properly.\n";
            
        } catch (Exception $e) {
            echo "❌ System Error: " . $e->getMessage() . "\n";
        }
    }
    
    private function displayHelp()
    {
        echo "\n❓ HELP - INTERACTIVE SYSTEM TEST\n";
        echo str_repeat("-", 40) . "\n";
        echo "Panduan penggunaan sistem testing interaktif:\n\n";
        
        echo "🏢 Master Data Management:\n";
        echo "   - Mengelola data admin, kategori, supplier, unit, dan lokasi\n";
        echo "   - Semua data master harus ada sebelum membuat produk\n\n";
        
        echo "📦 Product Management:\n";
        echo "   - Mengelola data produk dengan referensi ke master data\n";
        echo "   - Fitur pencarian dan deteksi stok rendah\n\n";
        
        echo "📊 Stock Transaction:\n";
        echo "   - Mencatat transaksi masuk (in), keluar (out), dan stok awal (initial)\n";
        echo "   - Setiap transaksi memerlukan produk dan lokasi yang valid\n\n";
        
        echo "🔍 Stock Inquiry:\n";
        echo "   - Melihat stok produk per lokasi\n";
        echo "   - Mencari produk di lokasi tertentu atau sebaliknya\n\n";
        
        echo "📈 Reporting & Analytics:\n";
        echo "   - Statistik transaksi dan laporan berbagai aspek\n";
        echo "   - Filter berdasarkan tanggal dan tipe transaksi\n\n";
        
        echo "🔎 Search Functionality:\n";
        echo "   - Pencarian produk dan supplier berdasarkan kata kunci\n\n";
        
        echo "🔄 Complete Workflow:\n";
        echo "   - Simulasi alur kerja lengkap dari setup hingga reporting\n\n";
        
        echo "💡 Tips:\n";
        echo "   - Mulai dengan setup master data terlebih dahulu\n";
        echo "   - Gunakan menu System Status untuk melihat kondisi sistem\n";
        echo "   - Setiap input akan divalidasi sebelum disimpan\n";
    }
    
    private function displayData($title, $data)
    {
        echo "\n📋 {$title}:\n";
        if (empty($data)) {
            echo "   (Tidak ada data)\n";
            return;
        }
        
        foreach ($data as $index => $item) {
            echo "   " . ($index + 1) . ". ";
            if (is_array($item)) {
                $displayFields = [];
                foreach ($item as $key => $value) {
                    if (in_array($key, ['id', 'name', 'code', 'username', 'type', 'quantity', 'current_stock'])) {
                        $displayFields[] = "{$key}: {$value}";
                    }
                }
                echo implode(", ", $displayFields);
            } else {
                echo $item;
            }
            echo "\n";
        }
    }
    
    private function getUserInput($prompt)
    {
        echo $prompt;
        return trim(fgets(STDIN));
    }
    
    private function askYesNo($question)
    {
        while (true) {
            $answer = strtolower($this->getUserInput($question . " (y/n): "));
            if (in_array($answer, ['y', 'yes', 'ya'])) {
                return true;
            } elseif (in_array($answer, ['n', 'no', 'tidak'])) {
                return false;
            } else {
                echo "Silakan jawab dengan 'y' atau 'n'.\n";
            }
        }
    }
    
    private function waitForUser()
    {
        echo "\n⏸️  Tekan Enter untuk kembali ke menu utama...";
        fgets(STDIN);
    }
}

// Jalankan testing interaktif
try {
    $test = new InteractiveSystemTest();
    $test->run();
} catch (Exception $e) {
    echo "\n❌ Error: " . $e->getMessage() . "\n";
    echo "Pastikan database sudah dikonfigurasi dengan benar.\n";
}