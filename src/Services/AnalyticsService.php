<?php
/**
 * Analytics Service
 * Service untuk analisis stok dan forecasting
 */

namespace StockManagement\Services;

use StockManagement\Models\Product;
use StockManagement\Models\ProductLocation;
use StockManagement\Models\Transaction;
use StockManagement\Core\Database;

class AnalyticsService
{
    private $productModel;
    private $productLocationModel;
    private $transactionModel;
    private $db;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->productLocationModel = new ProductLocation();
        $this->transactionModel = new Transaction();
        $this->db = Database::getInstance();
    }

    /**
     * Analisis stok keseluruhan
     */
    public function getStockAnalysis()
    {
        $products = $this->productModel->getAll();
        $analysis = [
            'total_products' => count($products),
            'empty_stock' => 0,
            'low_stock' => 0,
            'normal_stock' => 0,
            'overstock' => 0,
            'total_stock_value' => 0,
            'products_by_status' => [
                'empty' => [],
                'low' => [],
                'normal' => [],
                'overstock' => []
            ]
        ];

        foreach ($products as $product) {
            $totalStock = $this->productModel->getTotalStock($product['id']);
            $stockValue = $totalStock * ($product['selling_price'] ?? 0);
            $analysis['total_stock_value'] += $stockValue;

            $status = $this->getStockStatus($product, $totalStock);
            $analysis[$status . '_stock']++;
            
            $productInfo = [
                'id' => $product['id'],
                'code' => $product['code'],
                'name' => $product['name'],
                'current_stock' => $totalStock,
                'min_stock' => $product['min_stock'],
                'max_stock' => $product['max_stock'],
                'stock_value' => $stockValue
            ];
            
            $analysis['products_by_status'][$status][] = $productInfo;
        }

        return $analysis;
    }

    /**
     * Analisis stok per lokasi
     */
    public function getStockAnalysisByLocation($locationId = null)
    {
        if ($locationId) {
            $stockData = $this->productLocationModel->getByLocation($locationId);
        } else {
            $stockData = $this->productLocationModel->getAll();
        }

        $analysis = [];
        $locationGroups = [];

        // Kelompokkan berdasarkan lokasi
        foreach ($stockData as $stock) {
            $locId = $stock['location_id'];
            if (!isset($locationGroups[$locId])) {
                $locationGroups[$locId] = [
                    'location_id' => $locId,
                    'location_name' => $stock['location_name'] ?? 'Unknown',
                    'total_products' => 0,
                    'total_quantity' => 0,
                    'total_value' => 0,
                    'products' => []
                ];
            }

            $product = $this->productModel->getById($stock['product_id']);
            $stockValue = $stock['quantity'] * ($product['selling_price'] ?? 0);

            $locationGroups[$locId]['total_products']++;
            $locationGroups[$locId]['total_quantity'] += $stock['quantity'];
            $locationGroups[$locId]['total_value'] += $stockValue;
            $locationGroups[$locId]['products'][] = [
                'product_id' => $stock['product_id'],
                'product_name' => $product['name'] ?? 'Unknown',
                'quantity' => $stock['quantity'],
                'value' => $stockValue
            ];
        }

        return array_values($locationGroups);
    }

    /**
     * Forecasting berdasarkan usage average
     */
    public function getForecastAnalysis($days = 30)
    {
        $products = $this->productModel->getAll();
        $forecasts = [];

        foreach ($products as $product) {
            if ($product['usage_avg'] > 0) {
                $currentStock = $this->productModel->getTotalStock($product['id']);
                $dailyUsage = $product['usage_avg'];
                $projectedUsage = $dailyUsage * $days;
                $daysUntilEmpty = $currentStock > 0 ? ceil($currentStock / $dailyUsage) : 0;
                $reorderPoint = $product['reorder_point'] ?? ($dailyUsage * 7); // Default 7 hari
                
                $needsReorder = $currentStock <= $reorderPoint;
                $willRunOut = $daysUntilEmpty <= $days && $daysUntilEmpty > 0;

                $forecasts[] = [
                    'product_id' => $product['id'],
                    'product_code' => $product['code'],
                    'product_name' => $product['name'],
                    'current_stock' => $currentStock,
                    'daily_usage' => $dailyUsage,
                    'projected_usage_' . $days . '_days' => $projectedUsage,
                    'days_until_empty' => $daysUntilEmpty,
                    'reorder_point' => $reorderPoint,
                    'needs_reorder' => $needsReorder,
                    'will_run_out' => $willRunOut,
                    'recommended_order_quantity' => $this->calculateRecommendedOrderQuantity($product),
                    'priority' => $this->calculatePriority($currentStock, $reorderPoint, $daysUntilEmpty)
                ];
            }
        }

        // Urutkan berdasarkan prioritas
        usort($forecasts, function($a, $b) {
            return $b['priority'] <=> $a['priority'];
        });

        return $forecasts;
    }

    /**
     * Analisis pergerakan stok (trend)
     */
    public function getStockMovementAnalysis($productId = null, $days = 30)
    {
        $startDate = date('Y-m-d', strtotime("-{$days} days"));
        $endDate = date('Y-m-d');

        $transactions = $this->transactionModel->getByDateRange($startDate, $endDate);
        
        if ($productId) {
            $transactions = array_filter($transactions, function($t) use ($productId) {
                return $t['product_id'] == $productId;
            });
        }

        $analysis = [
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'days' => $days
            ],
            'summary' => [
                'total_transactions' => count($transactions),
                'stock_in' => ['count' => 0, 'quantity' => 0],
                'stock_out' => ['count' => 0, 'quantity' => 0],
                'net_movement' => 0
            ],
            'daily_movement' => [],
            'product_movement' => []
        ];

        $dailyData = [];
        $productData = [];

        foreach ($transactions as $transaction) {
            $date = date('Y-m-d', strtotime($transaction['transaction_date']));
            $productId = $transaction['product_id'];
            $type = $transaction['transaction_type'];
            $quantity = $transaction['quantity'];

            // Summary
            $analysis['summary'][$type === 'in' ? 'stock_in' : 'stock_out']['count']++;
            $analysis['summary'][$type === 'in' ? 'stock_in' : 'stock_out']['quantity'] += $quantity;
            
            if ($type === 'in') {
                $analysis['summary']['net_movement'] += $quantity;
            } else {
                $analysis['summary']['net_movement'] -= $quantity;
            }

            // Daily movement
            if (!isset($dailyData[$date])) {
                $dailyData[$date] = ['in' => 0, 'out' => 0, 'net' => 0];
            }
            $dailyData[$date][$type] += $quantity;
            $dailyData[$date]['net'] = $dailyData[$date]['in'] - $dailyData[$date]['out'];

            // Product movement
            if (!isset($productData[$productId])) {
                $product = $this->productModel->getById($productId);
                $productData[$productId] = [
                    'product_id' => $productId,
                    'product_name' => $product['name'] ?? 'Unknown',
                    'in' => 0,
                    'out' => 0,
                    'net' => 0,
                    'transactions' => 0
                ];
            }
            $productData[$productId][$type] += $quantity;
            $productData[$productId]['net'] = $productData[$productId]['in'] - $productData[$productId]['out'];
            $productData[$productId]['transactions']++;
        }

        // Format daily movement
        ksort($dailyData);
        foreach ($dailyData as $date => $data) {
            $analysis['daily_movement'][] = array_merge(['date' => $date], $data);
        }

        // Format product movement
        $analysis['product_movement'] = array_values($productData);

        return $analysis;
    }

    /**
     * Analisis ABC (berdasarkan nilai stok)
     */
    public function getABCAnalysis()
    {
        $products = $this->productModel->getAll();
        $productValues = [];

        // Hitung nilai stok setiap produk
        foreach ($products as $product) {
            $totalStock = $this->productModel->getTotalStock($product['id']);
            $stockValue = $totalStock * ($product['selling_price'] ?? 0);
            
            $productValues[] = [
                'product_id' => $product['id'],
                'product_code' => $product['code'],
                'product_name' => $product['name'],
                'stock_quantity' => $totalStock,
                'unit_price' => $product['selling_price'] ?? 0,
                'stock_value' => $stockValue
            ];
        }

        // Urutkan berdasarkan nilai stok (descending)
        usort($productValues, function($a, $b) {
            return $b['stock_value'] <=> $a['stock_value'];
        });

        $totalValue = array_sum(array_column($productValues, 'stock_value'));
        $cumulativeValue = 0;
        $analysis = ['A' => [], 'B' => [], 'C' => []];

        foreach ($productValues as $index => $product) {
            $cumulativeValue += $product['stock_value'];
            $cumulativePercentage = $totalValue > 0 ? ($cumulativeValue / $totalValue) * 100 : 0;
            
            $product['cumulative_value'] = $cumulativeValue;
            $product['cumulative_percentage'] = $cumulativePercentage;
            $product['value_percentage'] = $totalValue > 0 ? ($product['stock_value'] / $totalValue) * 100 : 0;

            // Klasifikasi ABC
            if ($cumulativePercentage <= 80) {
                $product['category'] = 'A';
                $analysis['A'][] = $product;
            } elseif ($cumulativePercentage <= 95) {
                $product['category'] = 'B';
                $analysis['B'][] = $product;
            } else {
                $product['category'] = 'C';
                $analysis['C'][] = $product;
            }
        }

        return [
            'total_value' => $totalValue,
            'categories' => $analysis,
            'summary' => [
                'A' => ['count' => count($analysis['A']), 'value' => array_sum(array_column($analysis['A'], 'stock_value'))],
                'B' => ['count' => count($analysis['B']), 'value' => array_sum(array_column($analysis['B'], 'stock_value'))],
                'C' => ['count' => count($analysis['C']), 'value' => array_sum(array_column($analysis['C'], 'stock_value'))]
            ]
        ];
    }

    /**
     * Mendapatkan produk yang perlu direorder
     */
    public function getReorderAlerts()
    {
        $products = $this->productModel->getAll();
        $alerts = [];

        foreach ($products as $product) {
            $currentStock = $this->productModel->getTotalStock($product['id']);
            $reorderPoint = $product['reorder_point'] ?? 0;
            $minStock = $product['min_stock'] ?? 0;

            if ($currentStock <= $reorderPoint || $currentStock <= $minStock) {
                $urgency = 'medium';
                if ($currentStock == 0) {
                    $urgency = 'critical';
                } elseif ($currentStock <= ($minStock * 0.5)) {
                    $urgency = 'high';
                }

                $alerts[] = [
                    'product_id' => $product['id'],
                    'product_code' => $product['code'],
                    'product_name' => $product['name'],
                    'current_stock' => $currentStock,
                    'min_stock' => $minStock,
                    'reorder_point' => $reorderPoint,
                    'recommended_order' => $this->calculateRecommendedOrderQuantity($product),
                    'urgency' => $urgency,
                    'days_until_empty' => $this->calculateDaysUntilEmpty($product, $currentStock)
                ];
            }
        }

        // Urutkan berdasarkan urgency
        $urgencyOrder = ['critical' => 3, 'high' => 2, 'medium' => 1];
        usort($alerts, function($a, $b) use ($urgencyOrder) {
            return $urgencyOrder[$b['urgency']] <=> $urgencyOrder[$a['urgency']];
        });

        return $alerts;
    }

    /**
     * Mendapatkan status stok produk
     */
    private function getStockStatus($product, $currentStock)
    {
        if ($currentStock == 0) {
            return 'empty';
        } elseif ($currentStock <= ($product['min_stock'] ?? 0)) {
            return 'low';
        } elseif ($currentStock >= ($product['max_stock'] ?? PHP_INT_MAX)) {
            return 'overstock';
        } else {
            return 'normal';
        }
    }

    /**
     * Menghitung recommended order quantity
     */
    private function calculateRecommendedOrderQuantity($product)
    {
        $maxStock = $product['max_stock'] ?? 0;
        $currentStock = $this->productModel->getTotalStock($product['id']);
        $usageAvg = $product['usage_avg'] ?? 0;
        
        // Jika ada max stock, order sampai max stock
        if ($maxStock > 0) {
            return max(0, $maxStock - $currentStock);
        }
        
        // Jika ada usage average, order untuk 30 hari
        if ($usageAvg > 0) {
            $monthlyUsage = $usageAvg * 30;
            return max(0, $monthlyUsage - $currentStock);
        }
        
        // Default: order minimal 100 unit
        return max(0, 100 - $currentStock);
    }

    /**
     * Menghitung prioritas untuk forecasting
     */
    private function calculatePriority($currentStock, $reorderPoint, $daysUntilEmpty)
    {
        $priority = 0;
        
        // Prioritas berdasarkan reorder point
        if ($currentStock <= $reorderPoint) {
            $priority += 50;
        }
        
        // Prioritas berdasarkan hari sampai habis
        if ($daysUntilEmpty > 0) {
            if ($daysUntilEmpty <= 7) {
                $priority += 40;
            } elseif ($daysUntilEmpty <= 14) {
                $priority += 30;
            } elseif ($daysUntilEmpty <= 30) {
                $priority += 20;
            }
        }
        
        // Prioritas berdasarkan stok kosong
        if ($currentStock == 0) {
            $priority += 100;
        }
        
        return $priority;
    }

    /**
     * Menghitung hari sampai stok habis
     */
    private function calculateDaysUntilEmpty($product, $currentStock)
    {
        $usageAvg = $product['usage_avg'] ?? 0;
        
        if ($usageAvg > 0 && $currentStock > 0) {
            return ceil($currentStock / $usageAvg);
        }
        
        return $currentStock > 0 ? 999 : 0; // 999 = tidak akan habis dalam waktu dekat
    }
}