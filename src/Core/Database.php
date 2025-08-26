<?php
/**
 * Database Connection Class
 * Kelas untuk mengelola koneksi database dengan PDO
 */

namespace StockManagement\Core;

use PDO;
use PDOException;

class Database
{
    private static $instance = null;
    private $connection;
    private $config;

    private function __construct()
    {
        $configFile = __DIR__ . '/../../config/database.php';
        if (!file_exists($configFile)) {
            throw new PDOException("Database configuration file not found: {$configFile}");
        }
        
        $this->config = require $configFile;
        
        if (!is_array($this->config)) {
            throw new PDOException("Invalid database configuration format");
        }
        
        // Set default values if not provided
        $this->config = array_merge([
            'host' => 'localhost',
            'dbname' => 'stockmanagement',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8mb4',
            'options' => []
        ], $this->config);
        
        $this->connect();
    }

    /**
     * Singleton pattern untuk koneksi database
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Membuat koneksi ke database
     */
    private function connect()
    {
        try {
            $dsn = "mysql:host={$this->config['host']};dbname={$this->config['dbname']};charset={$this->config['charset']}";
            
            // Default PDO options
            $defaultOptions = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $options = array_merge($defaultOptions, $this->config['options'] ?? []);
            
            $this->connection = new PDO($dsn, $this->config['username'], $this->config['password'], $options);
        } catch (PDOException $e) {
            throw new PDOException("Database connection failed: " . $e->getMessage());
        }
    }

    /**
     * Mendapatkan koneksi PDO
     */
    public function getConnection()
    {
        return $this->connection;
    }

    /**
     * Menjalankan query SELECT
     */
    public function select($query, $params = [])
    {
        try {
            $stmt = $this->connection->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new PDOException("Query execution failed: " . $e->getMessage());
        }
    }

    /**
     * Menjalankan query INSERT, UPDATE, DELETE
     */
    public function execute($query, $params = [])
    {
        try {
            $stmt = $this->connection->prepare($query);
            $result = $stmt->execute($params);
            return $result;
        } catch (PDOException $e) {
            throw new PDOException("Query execution failed: " . $e->getMessage());
        }
    }

    /**
     * Mendapatkan ID terakhir yang diinsert
     */
    public function lastInsertId()
    {
        return $this->connection->lastInsertId();
    }

    /**
     * Memulai transaksi
     */
    public function beginTransaction()
    {
        return $this->connection->beginTransaction();
    }

    /**
     * Commit transaksi
     */
    public function commit()
    {
        return $this->connection->commit();
    }

    /**
     * Rollback transaksi
     */
    public function rollback()
    {
        return $this->connection->rollback();
    }

    /**
     * Mencegah cloning object
     */
    private function __clone() {}

    /**
     * Mencegah unserialize object
     */
    public function __wakeup() {}
}