<?php
/**
 * Autoloader untuk Stock Management System
 * File ini memuat semua kelas secara otomatis
 */

// Memuat konfigurasi database
require_once __DIR__ . '/database.php';

// Autoloader function
spl_autoload_register(function ($className) {
    // Konversi namespace ke path
    $className = str_replace('StockManagement\\', '', $className);
    $className = str_replace('\\', DIRECTORY_SEPARATOR, $className);
    
    // Path ke file kelas
    $file = __DIR__ . '/../src/' . $className . '.php';
    
    // Jika file ada, muat file tersebut
    if (file_exists($file)) {
        require_once $file;
        return true;
    }
    
    return false;
});

// Inisialisasi error reporting untuk development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set timezone
date_default_timezone_set('Asia/Jakarta');

echo "Autoloader initialized successfully.\n";
