<?php

namespace StockManagement\Models;

use StockManagement\Core\Database;
use PDO;
use Exception;

class AuditLog
{
    private $db;
    private $table = 'audit_logs';
    
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($data)
    {
        try {
            $sql = "INSERT INTO {$this->table} (admin_id, action, table_name, record_id, old_values, new_values, ip_address, user_agent, created_at) 
                    VALUES (:admin_id, :action, :table_name, :record_id, :old_values, :new_values, :ip_address, :user_agent, NOW())";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':admin_id' => $data['admin_id'],
                ':action' => $data['action'],
                ':table_name' => $data['table_name'],
                ':record_id' => $data['record_id'] ?? null,
                ':old_values' => isset($data['old_values']) ? json_encode($data['old_values']) : null,
                ':new_values' => isset($data['new_values']) ? json_encode($data['new_values']) : null,
                ':ip_address' => $data['ip_address'] ?? $_SERVER['REMOTE_ADDR'] ?? null,
                ':user_agent' => $data['user_agent'] ?? $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);
            
            return $this->db->lastInsertId();
        } catch (Exception $e) {
            throw new Exception("Error creating audit log: " . $e->getMessage());
        }
    }
    
    public function getAll($limit = 100)
    {
        try {
            $sql = "SELECT al.*, a.username, a.full_name 
                    FROM {$this->table} al
                    LEFT JOIN admins a ON al.admin_id = a.id
                    ORDER BY al.created_at DESC
                    LIMIT :limit";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Decode JSON values
            foreach ($results as &$result) {
                if ($result['old_values']) {
                    $result['old_values'] = json_decode($result['old_values'], true);
                }
                if ($result['new_values']) {
                    $result['new_values'] = json_decode($result['new_values'], true);
                }
            }
            
            return $results;
        } catch (Exception $e) {
            throw new Exception("Error fetching audit logs: " . $e->getMessage());
        }
    }
    
    public function getByAdmin($adminId, $limit = 50)
    {
        try {
            $sql = "SELECT al.*, a.username, a.full_name 
                    FROM {$this->table} al
                    LEFT JOIN admins a ON al.admin_id = a.id
                    WHERE al.admin_id = :admin_id
                    ORDER BY al.created_at DESC
                    LIMIT :limit";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':admin_id', (int)$adminId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Decode JSON values
            foreach ($results as &$result) {
                if ($result['old_values']) {
                    $result['old_values'] = json_decode($result['old_values'], true);
                }
                if ($result['new_values']) {
                    $result['new_values'] = json_decode($result['new_values'], true);
                }
            }
            
            return $results;
        } catch (Exception $e) {
            throw new Exception("Error fetching audit logs by admin: " . $e->getMessage());
        }
    }
    
    public function getByTable($tableName, $limit = 50)
    {
        try {
            $sql = "SELECT al.*, a.username, a.full_name 
                    FROM {$this->table} al
                    LEFT JOIN admins a ON al.admin_id = a.id
                    WHERE al.table_name = :table_name
                    ORDER BY al.created_at DESC
                    LIMIT :limit";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':table_name', $tableName, PDO::PARAM_STR);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Decode JSON values
            foreach ($results as &$result) {
                if ($result['old_values']) {
                    $result['old_values'] = json_decode($result['old_values'], true);
                }
                if ($result['new_values']) {
                    $result['new_values'] = json_decode($result['new_values'], true);
                }
            }
            
            return $results;
        } catch (Exception $e) {
            throw new Exception("Error fetching audit logs by table: " . $e->getMessage());
        }
    }
    
    public function getByDateRange($startDate, $endDate, $limit = 100)
    {
        try {
            $sql = "SELECT al.*, a.username, a.full_name 
                    FROM {$this->table} al
                    LEFT JOIN admins a ON al.admin_id = a.id
                    WHERE DATE(al.created_at) BETWEEN :start_date AND :end_date
                    ORDER BY al.created_at DESC
                    LIMIT :limit";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':start_date', $startDate, PDO::PARAM_STR);
            $stmt->bindValue(':end_date', $endDate, PDO::PARAM_STR);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Decode JSON values
            foreach ($results as &$result) {
                if ($result['old_values']) {
                    $result['old_values'] = json_decode($result['old_values'], true);
                }
                if ($result['new_values']) {
                    $result['new_values'] = json_decode($result['new_values'], true);
                }
            }
            
            return $results;
        } catch (Exception $e) {
            throw new Exception("Error fetching audit logs by date range: " . $e->getMessage());
        }
    }
    
    public function logAction($adminId, $action, $tableName, $recordId = null, $oldValues = null, $newValues = null)
    {
        return $this->create([
            'admin_id' => $adminId,
            'action' => $action,
            'table_name' => $tableName,
            'record_id' => $recordId,
            'old_values' => $oldValues,
            'new_values' => $newValues
        ]);
    }
}