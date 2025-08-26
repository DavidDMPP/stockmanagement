<?php

namespace StockManagement\Services;

use StockManagement\Models\StockForecast;
use StockManagement\Models\StockAlert;
use StockManagement\Models\AuditLog;
use StockManagement\Models\Transaction;
use StockManagement\Models\ProductLocation;
use Exception;

class AdvancedAnalyticsService
{
    private $stockForecast;
    private $stockAlert;
    private $auditLog;
    private $transaction;
    private $productLocation;
    
    public function __construct()
    {
        $this->stockForecast = new StockForecast();
        $this->stockAlert = new StockAlert();
        $this->auditLog = new AuditLog();
        $this->transaction = new Transaction();
        $this->productLocation = new ProductLocation();
    }
    
    // Analytics & Forecasting Methods
    public function generateAllForecasts($forecastPeriod = 30, $leadTimeDays = 7)
    {
        try {
            $productLocations = $this->productLocation->getAll();
            $forecasts = [];
            
            foreach ($productLocations as $pl) {
                $forecast = $this->stockForecast->generateForecast(
                    $pl['product_id'],
                    $pl['location_id'],
                    $forecastPeriod,
                    $leadTimeDays
                );
                $forecasts[] = $forecast;
            }
            
            return $forecasts;
        } catch (Exception $e) {
            throw new Exception("Error generating all forecasts: " . $e->getMessage());
        }
    }
    
    public function generateForecastWithCustomUsage($productId, $locationId, $usageAverage, $forecastPeriod = 30, $leadTimeDays = 7)
    {
        try {
            return $this->stockForecast->generateForecast(
                $productId,
                $locationId,
                $forecastPeriod,
                $leadTimeDays,
                $usageAverage
            );
        } catch (Exception $e) {
            throw new Exception("Error generating forecast with custom usage: " . $e->getMessage());
        }
    }
    
    public function getUsageAnalytics($productId, $locationId, $days = 30)
    {
        try {
            $usageAverage = $this->stockForecast->calculateUsageAverage($productId, $locationId, $days);
            
            // Get transaction history for the period
            $transactions = $this->transaction->getByProduct($productId, 100);
            $locationTransactions = array_filter($transactions, function($t) use ($locationId) {
                return $t['location_id'] == $locationId;
            });
            
            // Calculate additional metrics
            $totalOut = 0;
            $totalIn = 0;
            $transactionDays = [];
            
            foreach ($locationTransactions as $transaction) {
                $transactionDate = date('Y-m-d', strtotime($transaction['transaction_date']));
                $cutoffDate = date('Y-m-d', strtotime("-{$days} days"));
                
                if ($transactionDate >= $cutoffDate) {
                    if ($transaction['type'] === 'out') {
                        $totalOut += $transaction['quantity'];
                    } elseif ($transaction['type'] === 'in') {
                        $totalIn += $transaction['quantity'];
                    }
                    $transactionDays[] = $transactionDate;
                }
            }
            
            $uniqueDays = array_unique($transactionDays);
            $activeDays = count($uniqueDays);
            
            return [
                'usage_average' => $usageAverage,
                'total_out' => $totalOut,
                'total_in' => $totalIn,
                'active_days' => $activeDays,
                'period_days' => $days,
                'usage_trend' => $activeDays > 0 ? round($totalOut / $activeDays, 2) : 0
            ];
        } catch (Exception $e) {
            throw new Exception("Error getting usage analytics: " . $e->getMessage());
        }
    }
    
    public function getReorderRecommendations()
    {
        try {
            return $this->stockForecast->getReorderRecommendations();
        } catch (Exception $e) {
            throw new Exception("Error getting reorder recommendations: " . $e->getMessage());
        }
    }
    
    // Monitoring & Alerts Methods
    public function checkAndCreateAlerts()
    {
        try {
            // Check for low stock alerts
            $lowStockItems = $this->stockAlert->checkLowStock();
            
            // Check for reorder point alerts
            $reorderRecommendations = $this->getReorderRecommendations();
            
            foreach ($reorderRecommendations as $recommendation) {
                $existingAlert = $this->stockAlert->checkExistingAlert(
                    $recommendation['product_id'],
                    $recommendation['location_id'],
                    'reorder_point'
                );
                
                if (!$existingAlert) {
                    $this->stockAlert->create([
                        'product_id' => $recommendation['product_id'],
                        'location_id' => $recommendation['location_id'],
                        'alert_type' => 'reorder_point',
                        'threshold_value' => $recommendation['reorder_point'],
                        'current_value' => $recommendation['current_stock'],
                        'message' => "Produk {$recommendation['product_name']} di {$recommendation['location_name']} perlu direorder. Stok saat ini: {$recommendation['current_stock']}, Reorder point: {$recommendation['reorder_point']}",
                        'is_active' => true
                    ]);
                }
            }
            
            return [
                'low_stock_items' => $lowStockItems,
                'reorder_recommendations' => $reorderRecommendations
            ];
        } catch (Exception $e) {
            throw new Exception("Error checking and creating alerts: " . $e->getMessage());
        }
    }
    
    public function getActiveAlerts($limit = 50)
    {
        try {
            return $this->stockAlert->getActive($limit);
        } catch (Exception $e) {
            throw new Exception("Error getting active alerts: " . $e->getMessage());
        }
    }
    
    public function getAlertsByType($alertType, $limit = 50)
    {
        try {
            return $this->stockAlert->getByType($alertType, $limit);
        } catch (Exception $e) {
            throw new Exception("Error getting alerts by type: " . $e->getMessage());
        }
    }
    
    public function markAlertAsRead($alertId)
    {
        try {
            return $this->stockAlert->markAsRead($alertId);
        } catch (Exception $e) {
            throw new Exception("Error marking alert as read: " . $e->getMessage());
        }
    }
    
    // Multi-location Tracking
    public function getMultiLocationStockSummary()
    {
        try {
            $productLocations = $this->productLocation->getAll();
            $summary = [];
            
            foreach ($productLocations as $pl) {
                $productId = $pl['product_id'];
                $productName = $pl['product_name'] ?? 'Unknown Product';
                $productCode = $pl['product_code'] ?? 'N/A';
                
                if (!isset($summary[$productId])) {
                    $summary[$productId] = [
                        'product_id' => $productId,
                        'product_name' => $productName,
                        'product_code' => $productCode,
                        'total_stock' => 0,
                        'locations' => [],
                        'location_count' => 0
                    ];
                }
                
                $summary[$productId]['total_stock'] += $pl['quantity'];
                $summary[$productId]['locations'][] = [
                    'location_id' => $pl['location_id'],
                    'location_name' => $pl['location_name'] ?? 'Unknown Location',
                    'quantity' => $pl['quantity'],
                    'min_stock' => $pl['min_stock'],
                    'max_stock' => $pl['max_stock']
                ];
                $summary[$productId]['location_count']++;
            }
            
            return array_values($summary);
        } catch (Exception $e) {
            throw new Exception("Error getting multi-location stock summary: " . $e->getMessage());
        }
    }
    
    // Audit Trail Methods
    public function logActivity($adminId, $action, $tableName, $recordId = null, $oldValues = null, $newValues = null)
    {
        try {
            return $this->auditLog->logAction($adminId, $action, $tableName, $recordId, $oldValues, $newValues);
        } catch (Exception $e) {
            throw new Exception("Error logging activity: " . $e->getMessage());
        }
    }
    
    public function getAuditTrail($limit = 100)
    {
        try {
            return $this->auditLog->getAll($limit);
        } catch (Exception $e) {
            throw new Exception("Error getting audit trail: " . $e->getMessage());
        }
    }
    
    public function getAuditTrailByAdmin($adminId, $limit = 50)
    {
        try {
            return $this->auditLog->getByAdmin($adminId, $limit);
        } catch (Exception $e) {
            throw new Exception("Error getting audit trail by admin: " . $e->getMessage());
        }
    }
    
    public function getAuditTrailByTable($tableName, $limit = 50)
    {
        try {
            return $this->auditLog->getByTable($tableName, $limit);
        } catch (Exception $e) {
            throw new Exception("Error getting audit trail by table: " . $e->getMessage());
        }
    }
    
    // Dashboard Summary
    public function getDashboardSummary()
    {
        try {
            $activeAlerts = $this->stockAlert->getAlertCount();
            $reorderRecommendations = count($this->getReorderRecommendations());
            $multiLocationSummary = $this->getMultiLocationStockSummary();
            $totalProducts = count($multiLocationSummary);
            $totalLocations = 0;
            $totalStock = 0;
            
            foreach ($multiLocationSummary as $product) {
                $totalLocations += $product['location_count'];
                $totalStock += $product['total_stock'];
            }
            
            return [
                'active_alerts' => $activeAlerts,
                'reorder_recommendations' => $reorderRecommendations,
                'total_products' => $totalProducts,
                'total_locations' => $totalLocations,
                'total_stock_value' => $totalStock,
                'last_updated' => date('Y-m-d H:i:s')
            ];
        } catch (Exception $e) {
            throw new Exception("Error getting dashboard summary: " . $e->getMessage());
        }
    }
}