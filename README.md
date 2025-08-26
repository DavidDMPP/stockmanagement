# Stock Management System - PHP Native Backend

Sistem manajemen stok berbasis PHP native yang dirancang untuk mengelola inventori, transaksi stok, dan analisis forecasting.

## 📋 Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Struktur Proyek](#struktur-proyek)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi](#instalasi)
- [Konfigurasi Database](#konfigurasi-database)
- [Cara Menjalankan Tes](#cara-menjalankan-tes)
- [Dokumentasi API](#dokumentasi-api)
- [Struktur Database](#struktur-database)
- [Penggunaan](#penggunaan)

## 🚀 Fitur Utama

### Master Data Management
- **Categories**: Manajemen kategori produk
- **Suppliers**: Manajemen data supplier
- **Units**: Manajemen satuan produk
- **Locations**: Manajemen lokasi penyimpanan
- **Admins**: Manajemen pengguna admin

### Product Management
- CRUD produk dengan relasi ke master data
- Manajemen stok per lokasi
- Transfer stok antar lokasi
- Monitoring status stok (empty, low, normal, overstock)
- Pencarian dan filtering produk

### Stock Transaction Management
- Transaksi stok masuk (Stock In)
- Transaksi stok keluar (Stock Out)
- Riwayat transaksi lengkap
- Generate nomor referensi otomatis
- Validasi stok sebelum transaksi

### Analytics & Forecasting
- Analisis stok keseluruhan
- Forecasting berdasarkan usage average
- Analisis ABC berdasarkan nilai stok
- Alert untuk reorder point
- Analisis pergerakan stok
- Statistik transaksi

## 📁 Struktur Proyek

```
stockmanagement/
├── config/
│   ├── database.php          # Konfigurasi database
│   └── config.php           # Konfigurasi aplikasi
├── src/
│   ├── autoload.php         # Autoloader untuk class
│   ├── Core/
│   │   └── Database.php     # Class database dengan PDO
│   ├── Models/              # Model untuk setiap entitas
│   │   ├── Admin.php
│   │   ├── Category.php
│   │   ├── Supplier.php
│   │   ├── Unit.php
│   │   ├── Location.php
│   │   ├── Product.php
│   │   ├── ProductLocation.php
│   │   └── Transaction.php
│   └── Services/            # Business logic layer
│       ├── MasterDataService.php
│       ├── ProductService.php
│       ├── TransactionService.php
│       └── AnalyticsService.php
├── tests/
│   ├── TestRunner.php       # Automated test runner
│   └── InteractiveTest.php  # Interactive testing script
├── logs/                    # Log files (auto-created)
├── uploads/                 # Upload directory (auto-created)
├── backups/                 # Backup directory (auto-created)
└── README.md               # Dokumentasi ini
```

## 💻 Persyaratan Sistem

- **PHP**: 7.4 atau lebih tinggi
- **MySQL**: 5.7 atau lebih tinggi (atau MariaDB 10.2+)
- **Extensions**: PDO, PDO_MySQL
- **Web Server**: Apache/Nginx (opsional, untuk development bisa menggunakan built-in PHP server)

## 🔧 Instalasi

### 1. Clone atau Download Proyek

```bash
# Jika menggunakan Git
git clone <repository-url> stockmanagement
cd stockmanagement

# Atau extract file ZIP ke folder stockmanagement
```

### 2. Verifikasi PHP dan Extensions

```bash
# Cek versi PHP
php --version

# Cek extensions yang diperlukan
php -m | grep -E "pdo|pdo_mysql"
```

### 3. Set Permissions (Linux/Mac)

```bash
chmod -R 755 .
chmod -R 777 logs/ uploads/ backups/
```

## 🗄️ Konfigurasi Database

### 1. Buat Database

```sql
CREATE DATABASE stockmanagement CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Import Schema Database

Gunakan file SQL dump yang telah disediakan untuk membuat struktur tabel.

### 3. Konfigurasi Koneksi

Edit file `config/database.php`:

```php
return [
    'host' => 'localhost',
    'dbname' => 'stockmanagement',
    'username' => 'your_username',
    'password' => 'your_password',
    'charset' => 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
];
```

## 🧪 Cara Menjalankan Tes

### 1. Automated Test Runner

Menjalankan semua tes secara otomatis:

```bash
# Dari root directory proyek
php tests/TestRunner.php
```

Test runner akan:
- Menguji koneksi database
- Menguji semua operasi CRUD untuk master data
- Menguji manajemen produk dan stok
- Menguji transaksi stok
- Menguji fitur analytics
- Menampilkan summary hasil tes

### 2. Interactive Test

Menjalankan tes interaktif melalui menu:

```bash
# Dari root directory proyek
php tests/InteractiveTest.php
```

Interactive test menyediakan:
- Menu untuk testing setiap modul
- Input manual untuk testing data
- Tampilan hasil real-time
- Navigasi menu yang user-friendly

### 3. Test Database Connection

Untuk menguji koneksi database saja:

```bash
php -r "require 'src/autoload.php'; try { \$db = \StockManagement\Core\Database::getInstance(); \$result = \$db->select('SELECT 1'); echo 'Database connection successful!'; } catch(Exception \$e) { echo 'Error: ' . \$e->getMessage(); }"
```

## 📊 Struktur Database

### Tabel Utama:

1. **admins** - Data administrator sistem
2. **categories** - Kategori produk
3. **suppliers** - Data supplier
4. **units** - Satuan produk
5. **locations** - Lokasi penyimpanan
6. **products** - Data produk
7. **product_locations** - Stok produk per lokasi
8. **transactions** - Transaksi stok masuk/keluar

### Relasi Tabel:

- Products → Categories (many-to-one)
- Products → Suppliers (many-to-one)
- Products → Units (many-to-one)
- ProductLocations → Products (many-to-one)
- ProductLocations → Locations (many-to-one)
- Transactions → Products (many-to-one)
- Transactions → Locations (many-to-one)
- Transactions → Suppliers (many-to-one, optional)
- Transactions → Admins (many-to-one)

## 🔨 Penggunaan

### Contoh Penggunaan Basic

```php
<?php
require_once 'src/autoload.php';

use StockManagement\Services\MasterDataService;
use StockManagement\Services\ProductService;
use StockManagement\Services\TransactionService;

// Inisialisasi services
$masterData = new MasterDataService();
$productService = new ProductService();
$transactionService = new TransactionService();

// Contoh: Membuat kategori baru
$categoryId = $masterData->createCategory([
    'name' => 'Electronics',
    'description' => 'Electronic products'
]);

// Contoh: Membuat produk baru
$productId = $productService->createProduct([
    'code' => 'LAPTOP001',
    'name' => 'Laptop Gaming',
    'category_id' => $categoryId,
    'supplier_id' => 1,
    'unit_id' => 1,
    'purchase_price' => 10000000,
    'selling_price' => 12000000,
    'min_stock' => 5,
    'max_stock' => 50
]);

// Contoh: Transaksi stok masuk
$transactionId = $transactionService->stockIn(
    $productId,     // Product ID
    1,              // Location ID
    10,             // Quantity
    10000000,       // Unit Price
    1,              // Supplier ID
    'PO-2024-001',  // Reference Number
    'Initial stock', // Notes
    1               // Admin ID
);
```

### Contoh Analytics

```php
use StockManagement\Services\AnalyticsService;

$analytics = new AnalyticsService();

// Analisis stok keseluruhan
$stockAnalysis = $analytics->getStockAnalysis();
echo "Total Products: " . $stockAnalysis['total_products'];
echo "Low Stock Products: " . $stockAnalysis['low_stock'];

// Forecasting
$forecast = $analytics->getForecastAnalysis(30); // 30 hari ke depan
foreach ($forecast as $item) {
    if ($item['needs_reorder']) {
        echo "Product {$item['product_name']} needs reorder!\n";
    }
}

// Reorder alerts
$alerts = $analytics->getReorderAlerts();
foreach ($alerts as $alert) {
    echo "ALERT: {$alert['product_name']} - Stock: {$alert['current_stock']}\n";
}
```

## 🔧 Konfigurasi Lanjutan

### Environment Configuration

Edit `config/config.php` untuk mengatur:
- Environment (development/testing/production)
- Logging level
- Security settings
- Default stock values
- Notification settings

### Custom Configuration

Buat file `config/config.local.php` untuk override konfigurasi lokal:

```php
<?php
// Override untuk development lokal
define('LOG_LEVEL', 'DEBUG');
define('SQL_DEBUG', true);
define('CREATE_TEST_DATA', true);
```

## 🐛 Troubleshooting

### Error: "Class not found"
- Pastikan autoloader berjalan: `require_once 'src/autoload.php'`
- Periksa namespace dan nama class

### Error: "Database connection failed"
- Periksa konfigurasi database di `config/database.php`
- Pastikan MySQL service berjalan
- Periksa username, password, dan nama database

### Error: "Permission denied"
- Set permission yang benar untuk folder logs, uploads, backups
- Pada Linux/Mac: `chmod -R 777 logs/ uploads/ backups/`

### Error: "PDO extension not found"
- Install PHP PDO extension
- Pada Ubuntu: `sudo apt-get install php-pdo php-mysql`
- Pada Windows: uncomment `extension=pdo_mysql` di php.ini

## 📝 Logging

Sistem menggunakan logging untuk debugging:
- Log files disimpan di folder `logs/`
- Level logging: DEBUG, INFO, WARNING, ERROR
- Set `LOG_ENABLED = true` di config untuk mengaktifkan

## 🔒 Security Notes

- Password di-hash menggunakan `password_hash()`
- Prepared statements untuk mencegah SQL injection
- Input validation di semua service layer
- Session timeout configuration
- Rate limiting untuk API (future feature)

## 🚀 Integrasi Frontend

Sistem ini dirancang untuk mudah diintegrasikan dengan frontend:
- Service layer yang clean dan terstruktur
- Return data dalam format array/object
- Error handling yang konsisten
- Separation of concerns yang jelas

## 📞 Support

Untuk pertanyaan atau issue:
1. Jalankan test runner untuk diagnosa
2. Periksa log files di folder `logs/`
3. Pastikan semua requirements terpenuhi
4. Periksa konfigurasi database

---

**Stock Management System v1.0.0**  
Developed with ❤️ using PHP Native
