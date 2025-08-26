# Setup Guide - Sistem Manajemen Stok

## Persyaratan Sistem

### Server Requirements
- **PHP**: 7.4 atau lebih tinggi
- **MySQL**: 5.7 atau lebih tinggi (atau MariaDB 10.2+)
- **Apache**: 2.4+ dengan mod_rewrite enabled
- **Extensions PHP**: PDO, PDO_MySQL, JSON, mbstring

### Development Environment
- **XAMPP** (Recommended) atau **WAMP**//**LAMP**
- **Browser**: Chrome, Firefox, Safari, atau Edge (versi terbaru)
- **Text Editor**: VS Code, Sublime Text, atau editor lainnya

## Instalasi Step-by-Step

### 1. Download dan Extract
```bash
# Download project ke direktori web server
# Untuk XAMPP: C:\xampp\htdocs\stockmanagement
# Untuk WAMP: C:\wamp64\www\stockmanagement
```

### 2. Database Setup

#### A. Buat Database
```sql
-- Akses phpMyAdmin atau MySQL command line
CREATE DATABASE stockmanagement CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### B. Import Database Schema
```bash
# Via phpMyAdmin: Import file stock_management.sql
# Via command line:
mysql -u root -p stockmanagement < stock_management.sql
```

#### C. Update Database Structure (Advanced Features)
```bash
# Jalankan script update database
php update_database.php
```

### 3. Konfigurasi Database

Edit file `config/database.php`:
```php
<?php
return [
    'host' => 'localhost',
    'dbname' => 'stockmanagement',
    'username' => 'root',        // Sesuaikan dengan username MySQL Anda
    'password' => '',            // Sesuaikan dengan password MySQL Anda
    'charset' => 'utf8mb4'
];
?>
```

### 4. Test Backend

#### A. Test Database Connection
```bash
php test_connection.php
```

#### B. Test Interactive System
```bash
php interactive_system_test.php
```

#### C. Test API Endpoints
```bash
# Akses di browser:
http://localhost/stockmanagement/api/
```

### 5. Setup Frontend

#### A. Konfigurasi API URL
Edit file `frontend/js/app.js`:
```javascript
const API_BASE_URL = '../api'; // Sesuaikan jika perlu
```

#### B. Test Frontend
```bash
# Akses di browser:
http://localhost/stockmanagement/frontend/
```

## Konfigurasi Apache (Opsional)

### Virtual Host Setup
Tambahkan di `httpd-vhosts.conf`:
```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/stockmanagement"
    ServerName stockmanagement.local
    <Directory "C:/xampp/htdocs/stockmanagement">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Tambahkan di `hosts` file:
```
127.0.0.1 stockmanagement.local
```

## Data Awal (Seeding)

### 1. Jalankan Interactive Test
```bash
php interactive_system_test.php
```

### 2. Pilih Menu untuk Input Data:
- **Master Data Management** → Input kategori, supplier, lokasi, unit
- **Product Management** → Input produk
- **Stock Transaction** → Input transaksi awal

### 3. Contoh Data Minimal:

#### Kategori:
- Alat Tulis
- Elektronik
- Makanan

#### Supplier:
- PT. Supplier A
- CV. Supplier B
- Toko Supplier C

#### Lokasi:
- Gudang Utama
- Toko Cabang 1
- Toko Cabang 2

#### Unit:
- Pcs (Pieces)
- Box
- Kg (Kilogram)

## Testing

### 1. Backend Testing
```bash
# Test semua fitur melalui terminal
php interactive_system_test.php

# Test individual components
php test_connection.php
php test_models.php
```

### 2. API Testing
```bash
# Test dengan curl atau Postman
curl http://localhost/stockmanagement/api/
curl http://localhost/stockmanagement/api/products
curl http://localhost/stockmanagement/api/categories
```

### 3. Frontend Testing
- Buka `http://localhost/stockmanagement/frontend/`
- Test navigasi antar halaman
- Test form input dan pencarian
- Test analytics dan forecasting

## Troubleshooting

### Common Issues

#### 1. Database Connection Error
```
Error: SQLSTATE[HY000] [1045] Access denied
Solution: Periksa username/password di config/database.php
```

#### 2. API 404 Error
```
Error: API endpoint not found
Solution: 
- Pastikan mod_rewrite enabled di Apache
- Periksa file .htaccess di folder api/
- Restart Apache server
```

#### 3. CORS Error di Frontend
```
Error: Access to fetch blocked by CORS policy
Solution: 
- Pastikan .htaccess di api/ sudah benar
- Akses frontend melalui server (bukan file://)
```

#### 4. PHP Extension Missing
```
Error: Class 'PDO' not found
Solution: Enable extension=pdo_mysql di php.ini
```

### Debug Mode

Untuk debugging, edit `config/database.php`:
```php
// Tambahkan untuk debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
```

## Security Checklist

### Production Deployment
- [ ] Ganti password database default
- [ ] Disable error display di production
- [ ] Setup HTTPS
- [ ] Backup database secara berkala
- [ ] Update PHP dan MySQL ke versi terbaru
- [ ] Restrict file permissions
- [ ] Enable firewall

### File Permissions (Linux/Mac)
```bash
# Set proper permissions
chmod 755 stockmanagement/
chmod 644 stockmanagement/*.php
chmod 600 config/database.php
```

## Maintenance

### Regular Tasks
1. **Database Backup**
   ```bash
   mysqldump -u root -p stockmanagement > backup_$(date +%Y%m%d).sql
   ```

2. **Log Monitoring**
   - Check Apache error logs
   - Monitor PHP error logs
   - Review application logs

3. **Performance Monitoring**
   - Database query optimization
   - API response time monitoring
   - Frontend performance testing

## Support

### Documentation
- **Backend**: `DOKUMENTASI_PROJECT.md`
- **Frontend**: `frontend/README.md`
- **API**: `http://localhost/stockmanagement/api/` (endpoint list)

### Getting Help
1. Check error logs first
2. Review documentation
3. Test with minimal data
4. Create issue with detailed error information

## Next Steps

Setelah setup berhasil:
1. Input data master (kategori, supplier, lokasi, unit)
2. Tambahkan produk
3. Input transaksi stok awal
4. Test fitur analytics dan forecasting
5. Customize frontend sesuai kebutuhan
6. Deploy ke production server

---

**Selamat! Sistem Manajemen Stok Anda sudah siap digunakan.**