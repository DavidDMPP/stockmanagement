<?php

namespace StockManagement\Models;

use StockManagement\Core\Database;
use PDO;
use Exception;

class StockForecast
{
    private $db;
    private $table = 'stock_forecasts';
    
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($data)
    {
        try {
            $sql = "INSERT INTO {$this->table} (product_id, location_id, forecast_period, usage_average, predicted_demand, reorder_point, reorder_quantity, lead_time_days, forecast_date, created_at) 
                    VALUES (:product_id, :location_id, :forecast_period, :usage_average, :predicted_demand, :reorder_point, :reorder_quantity, :lead_time_days, :forecast_date, NOW())";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':product_id' => $data['product_id'],
                ':location_id' => $data['location_id'],
                ':forecast_period' => $data['forecast_period'],
                ':usage_average' => $data['usage_average'],
                ':predicted_demand' => $data['predicted_demand'],
                ':reorder_point' => $data['reorder_point'],
                ':reorder_quantity' => $data['reorder_quantity'],
                ':lead_time_days' => $data['lead_time_days'],
                ':forecast_date' => $data['forecast_date']
            ]);
            
            return $this->db->lastInsertId();
        } catch (Exception $e) {
            throw new Exception("Error creating stock forecast: " . $e->getMessage());
        }
    }
    
    public function getAll($limit = 50)
    {
        try {
            $sql = "SELECT sf.*, p.name as product_name, p.code as product_code, l.name as location_name
                    FROM {$this->table} sf
                    LEFT JOIN products p ON sf.product_id = p.id
                    LEFT JOIN locations l ON sf.location_id = l.id
                    ORDER BY sf.forecast_date DESC
                    LIMIT :limit";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error fetching stock forecasts: " . $e->getMessage());
        }
    }
    
    public function getByProduct($productId, $limit = 10)
    {
        try {
            $sql = "SELECT sf.*, p.name as product_name, p.code as product_code, l.name as location_name
                    FROM {$this->table} sf
                    LEFT JOIN products p ON sf.product_id = p.id
                    LEFT JOIN locations l ON sf.location_id = l.id
                    WHERE sf.product_id = :product_id
                    ORDER BY sf.forecast_date DESC
                    LIMIT :limit";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':product_id', (int)$productId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error fetching forecasts by product: " . $e->getMessage());
        }
    }
    
    public function calculateUsageAverage($productId, $locationId, $days = 30)
    {
        try {
            $sql = "SELECT 
                        SUM(CASE WHEN type = 'out' THEN quantity ELSE 0 END) as total_out,
                        SUM(CASE WHEN type = 'in' THEN quantity ELSE 0 END) as total_in,
                        COUNT(DISTINCT DATE(transaction_date)) as active_days
                    FROM transactions 
                    WHERE product_id = :product_id 
                    AND location_id = :location_id 
                    AND transaction_date >= DATE_SUB(CURDATE(), INTERVAL :days DAY)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':product_id' => $productId,
                ':location_id' => $locationId,
                ':days' => $days
            ]);
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // If there are OUT transactions, use them for usage calculation
            if ($result['total_out'] > 0 && $result['active_days'] > 0) {
                return round($result['total_out'] / $result['active_days'], 2);
            }
            
            // If no OUT transactions but there are IN transactions,
            // estimate usage based on current stock and time period
            if ($result['total_in'] > 0) {
                // Get current stock
                $currentStockSql = "SELECT quantity FROM product_locations 
                                   WHERE product_id = :product_id AND location_id = :location_id";
                $stockStmt = $this->db->prepare($currentStockSql);
                $stockStmt->execute([':product_id' => $productId, ':location_id' => $locationId]);
                $stockResult = $stockStmt->fetch(PDO::FETCH_ASSOC);
                
                if ($stockResult && $stockResult['quantity'] > 0) {
                    // Estimate usage: if current stock can last for the period,
                    // then usage = current_stock / days
                    return round($stockResult['quantity'] / $days, 2);
                }
            }
            
            return 0;
        } catch (Exception $e) {
            throw new Exception("Error calculating usage average: " . $e->getMessage());
        }
    }
    
    public function calculateReorderPoint($usageAverage, $leadTimeDays, $safetyStock = 0)
    {
        // Reorder Point = (Average Daily Usage × Lead Time) + Safety Stock
        return ($usageAverage * $leadTimeDays) + $safetyStock;
    }
    
    public function calculateReorderQuantity($usageAverage, $orderCycleDays = 30)
    {
        // Economic Order Quantity simplified: Usage Average × Order Cycle
        return $usageAverage * $orderCycleDays;
    }
    
    public function generateForecast($productId, $locationId, $forecastPeriod = 30, $leadTimeDays = 7, $usageAverage = null)
    {
        try {
            // Calculate usage average if not provided
            if ($usageAverage === null) {
                $usageAverage = $this->calculateUsageAverage($productId, $locationId);
            }
            
            // Calculate predicted demand
            $predictedDemand = $usageAverage * $forecastPeriod;
            
            // Calculate reorder point
            $safetyStock = $usageAverage * 3; // 3 days safety stock
            $reorderPoint = $this->calculateReorderPoint($usageAverage, $leadTimeDays, $safetyStock);
            
            // Calculate reorder quantity
            $reorderQuantity = $this->calculateReorderQuantity($usageAverage);
            
            // Save forecast
            $forecastData = [
                'product_id' => $productId,
                'location_id' => $locationId,
                'forecast_period' => $forecastPeriod,
                'usage_average' => $usageAverage,
                'predicted_demand' => $predictedDemand,
                'reorder_point' => $reorderPoint,
                'reorder_quantity' => $reorderQuantity,
                'lead_time_days' => $leadTimeDays,
                'forecast_date' => date('Y-m-d')
            ];
            
            $forecastId = $this->create($forecastData);
            
            return array_merge($forecastData, ['id' => $forecastId]);
        } catch (Exception $e) {
            throw new Exception("Error generating forecast: " . $e->getMessage());
        }
    }
    
    public function getReorderRecommendations()
    {
        try {
            $sql = "SELECT 
                        pl.product_id,
                        pl.location_id,
                        pl.quantity as current_stock,
                        sf.reorder_point,
                        sf.reorder_quantity,
                        sf.usage_average,
                        sf.lead_time_days,
                        p.name as product_name,
                        p.code as product_code,
                        l.name as location_name
                    FROM product_locations pl
                    LEFT JOIN {$this->table} sf ON pl.product_id = sf.product_id AND pl.location_id = sf.location_id
                    LEFT JOIN products p ON pl.product_id = p.id
                    LEFT JOIN locations l ON pl.location_id = l.id
                    WHERE sf.id IS NOT NULL 
                    AND pl.quantity <= sf.reorder_point
                    AND sf.forecast_date = (
                        SELECT MAX(forecast_date) 
                        FROM {$this->table} sf2 
                        WHERE sf2.product_id = sf.product_id 
                        AND sf2.location_id = sf.location_id
                    )
                    ORDER BY (sf.reorder_point - pl.quantity) DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error getting reorder recommendations: " . $e->getMessage());
        }
    }
    
    public function getLatestForecast($productId, $locationId)
    {
        try {
            $sql = "SELECT sf.*, p.name as product_name, p.code as product_code, l.name as location_name
                    FROM {$this->table} sf
                    LEFT JOIN products p ON sf.product_id = p.id
                    LEFT JOIN locations l ON sf.location_id = l.id
                    WHERE sf.product_id = :product_id AND sf.location_id = :location_id
                    ORDER BY sf.forecast_date DESC
                    LIMIT 1";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':product_id' => $productId,
                ':location_id' => $locationId
            ]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error getting latest forecast: " . $e->getMessage());
        }
    }
}