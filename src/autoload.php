<?php
/**
 * Autoloader untuk sistem manajemen stok
 * Memuat kelas-kelas secara otomatis berdasarkan namespace
 */

spl_autoload_register(function ($className) {
    // Namespace base untuk proyek ini
    $baseNamespace = 'StockManagement\\';
    
    // Cek apakah kelas menggunakan namespace proyek ini
    if (strpos($className, $baseNamespace) === 0) {
        // Hapus base namespace dari nama kelas
        $relativeClass = substr($className, strlen($baseNamespace));
        
        // Ganti namespace separator dengan directory separator
        $file = __DIR__ . '/' . str_replace('\\', '/', $relativeClass) . '.php';
        
        // Muat file jika ada
        if (file_exists($file)) {
            require_once $file;
        }
    }
});
