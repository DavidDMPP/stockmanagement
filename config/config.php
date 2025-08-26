<?php
/**
 * Configuration File
 * File konfigurasi utama untuk sistem manajemen stok
 */

// Environment Configuration
define('ENVIRONMENT', 'development'); // development, testing, production

// Application Configuration
define('APP_NAME', 'Stock Management System');
define('APP_VERSION', '1.0.0');
define('APP_TIMEZONE', 'Asia/Jakarta');

// Set timezone
date_default_timezone_set(APP_TIMEZONE);

// Error Reporting based on environment
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
}

// Logging Configuration
define('LOG_ENABLED', true);
define('LOG_LEVEL', 'INFO'); // DEBUG, INFO, WARNING, ERROR
define('LOG_PATH', __DIR__ . '/../logs/');

// Security Configuration
define('PASSWORD_MIN_LENGTH', 6);
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('MAX_LOGIN_ATTEMPTS', 5);

// Stock Configuration
define('DEFAULT_MIN_STOCK', 10);
define('DEFAULT_MAX_STOCK', 1000);
define('DEFAULT_REORDER_POINT', 20);
define('DEFAULT_USAGE_AVG', 1);

// Pagination Configuration
define('DEFAULT_PAGE_SIZE', 20);
define('MAX_PAGE_SIZE', 100);

// File Upload Configuration
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx']);
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// Cache Configuration
define('CACHE_ENABLED', false);
define('CACHE_DURATION', 3600); // 1 hour

// Backup Configuration
define('BACKUP_ENABLED', true);
define('BACKUP_PATH', __DIR__ . '/../backups/');
define('BACKUP_RETENTION_DAYS', 30);

// Email Configuration (for notifications)
define('EMAIL_ENABLED', false);
define('SMTP_HOST', 'localhost');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', '');
define('SMTP_PASSWORD', '');
define('SMTP_ENCRYPTION', 'tls');
define('FROM_EMAIL', 'noreply@stockmanagement.com');
define('FROM_NAME', 'Stock Management System');

// Notification Configuration
define('NOTIFICATION_ENABLED', true);
define('LOW_STOCK_NOTIFICATION', true);
define('REORDER_NOTIFICATION', true);
define('TRANSACTION_NOTIFICATION', false);

// Analytics Configuration
define('ANALYTICS_ENABLED', true);
define('FORECAST_DAYS_DEFAULT', 30);
define('ABC_ANALYSIS_ENABLED', true);
define('STOCK_MOVEMENT_DAYS_DEFAULT', 30);

// API Configuration (for future use)
define('API_ENABLED', false);
define('API_VERSION', 'v1');
define('API_RATE_LIMIT', 100); // requests per hour

// Development/Testing Configuration
if (ENVIRONMENT === 'development' || ENVIRONMENT === 'testing') {
    // Enable more detailed logging
    define('DEBUG_MODE', true);
    define('SQL_DEBUG', false); // Set to true to log all SQL queries
    
    // Test data configuration
    define('CREATE_TEST_DATA', false); // Set to true to create sample data
    define('RESET_DB_ON_TEST', false); // Set to true to reset database before tests
}

// Production Configuration
if (ENVIRONMENT === 'production') {
    define('DEBUG_MODE', false);
    define('SQL_DEBUG', false);
    define('CREATE_TEST_DATA', false);
    define('RESET_DB_ON_TEST', false);
}

// Helper Functions
function getConfig($key, $default = null) {
    return defined($key) ? constant($key) : $default;
}

function isProduction() {
    return ENVIRONMENT === 'production';
}

function isDevelopment() {
    return ENVIRONMENT === 'development';
}

function isTesting() {
    return ENVIRONMENT === 'testing';
}

// Create necessary directories if they don't exist
function createDirectories() {
    $directories = [
        LOG_PATH,
        UPLOAD_PATH,
        BACKUP_PATH
    ];
    
    foreach ($directories as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }
}

// Initialize directories
createDirectories();

// Load environment-specific configuration if exists
$envConfigFile = __DIR__ . '/config.' . ENVIRONMENT . '.php';
if (file_exists($envConfigFile)) {
    require_once $envConfigFile;
}

// Load local configuration if exists (for local overrides)
$localConfigFile = __DIR__ . '/config.local.php';
if (file_exists($localConfigFile)) {
    require_once $localConfigFile;
}