<?php
/**
 * REST API Router untuk Sistem Manajemen Stok
 * 
 * Endpoint utama untuk frontend HTML native
 * Menggunakan routing sederhana dengan switch case
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once '../config/autoload.php';

use StockManagement\Services\MasterDataService;
use StockManagement\Services\ProductService;
use StockManagement\Services\TransactionService;
use StockManagement\Services\AnalyticsService;
use StockManagement\Services\AdvancedAnalyticsService;

// Parse URL path
$request_uri = $_SERVER['REQUEST_URI'];
$path = parse_url($request_uri, PHP_URL_PATH);
$path = str_replace('/api', '', $path);
$path_parts = array_filter(explode('/', $path));

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

// Initialize services
$masterDataService = new MasterDataService();
$productService = new ProductService();
$transactionService = new TransactionService();
$analyticsService = new AnalyticsService();
$advancedAnalyticsService = new AdvancedAnalyticsService();

try {
    // Route handling
    if (empty($path_parts)) {
        // API Info
        echo json_encode([
            'status' => 'success',
            'message' => 'Stock Management API v1.0',
            'endpoints' => [
                'categories' => '/api/categories',
                'suppliers' => '/api/suppliers',
                'locations' => '/api/locations',
                'units' => '/api/units',
                'products' => '/api/products',
                'stock' => '/api/stock',
                'analytics' => '/api/analytics'
            ]
        ]);
        exit;
    }

    $resource = $path_parts[1] ?? '';
    $id = $path_parts[2] ?? null;
    $action = $path_parts[3] ?? null;

    switch ($resource) {
        case 'categories':
            handleCategories($method, $id, $input, $masterDataService);
            break;
            
        case 'suppliers':
            handleSuppliers($method, $id, $input, $masterDataService);
            break;
            
        case 'locations':
            handleLocations($method, $id, $input, $masterDataService);
            break;
            
        case 'units':
            handleUnits($method, $id, $input, $masterDataService);
            break;
            
        case 'products':
            handleProducts($method, $id, $action, $input, $productService);
            break;
            
        case 'stock':
            handleStock($method, $id, $action, $input, $transactionService);
            break;
            
        case 'analytics':
            handleAnalytics($method, $id, $action, $input, $advancedAnalyticsService);
            break;
            
        default:
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'Endpoint not found']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

// Categories handler
function handleCategories($method, $id, $input, $service) {
    switch ($method) {
        case 'GET':
            if ($id) {
                $result = $service->getCategoryById($id);
            } else {
                $result = $service->getAllCategories();
            }
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'POST':
            $result = $service->createCategory($input);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'PUT':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'ID required']);
                return;
            }
            $result = $service->updateCategory($id, $input);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'DELETE':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'ID required']);
                return;
            }
            $result = $service->deleteCategory($id);
            echo json_encode(['status' => 'success', 'message' => 'Category deleted']);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    }
}

// Suppliers handler
function handleSuppliers($method, $id, $input, $service) {
    switch ($method) {
        case 'GET':
            if ($id) {
                $result = $service->getSupplierById($id);
            } else {
                $result = $service->getAllSuppliers();
            }
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'POST':
            $result = $service->createSupplier($input);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'PUT':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'ID required']);
                return;
            }
            $result = $service->updateSupplier($id, $input);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'DELETE':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'ID required']);
                return;
            }
            $result = $service->deleteSupplier($id);
            echo json_encode(['status' => 'success', 'message' => 'Supplier deleted']);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    }
}

// Locations handler
function handleLocations($method, $id, $input, $service) {
    switch ($method) {
        case 'GET':
            if ($id) {
                $result = $service->getLocationById($id);
            } else {
                $result = $service->getAllLocations();
            }
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'POST':
            $result = $service->createLocation($input);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'PUT':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'ID required']);
                return;
            }
            $result = $service->updateLocation($id, $input);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'DELETE':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'ID required']);
                return;
            }
            $result = $service->deleteLocation($id);
            echo json_encode(['status' => 'success', 'message' => 'Location deleted']);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    }
}

// Units handler
function handleUnits($method, $id, $input, $service) {
    switch ($method) {
        case 'GET':
            if ($id) {
                $result = $service->getUnitById($id);
            } else {
                $result = $service->getAllUnits();
            }
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'POST':
            $result = $service->createUnit($input);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'PUT':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'ID required']);
                return;
            }
            $result = $service->updateUnit($id, $input);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'DELETE':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'ID required']);
                return;
            }
            $result = $service->deleteUnit($id);
            echo json_encode(['status' => 'success', 'message' => 'Unit deleted']);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    }
}

// Products handler
function handleProducts($method, $id, $action, $input, $service) {
    switch ($method) {
        case 'GET':
            if ($action === 'search') {
                $query = $_GET['q'] ?? '';
                $result = $service->searchProducts($query);
            } elseif ($id) {
                $result = $service->getProductById($id);
            } else {
                $result = $service->getAllProducts();
            }
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'POST':
            $result = $service->createProduct($input);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'PUT':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'ID required']);
                return;
            }
            $result = $service->updateProduct($id, $input);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'DELETE':
            if (!$id) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'ID required']);
                return;
            }
            $result = $service->deleteProduct($id);
            echo json_encode(['status' => 'success', 'message' => 'Product deleted']);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    }
}

// Stock handler
function handleStock($method, $id, $action, $input, $service) {
    switch ($method) {
        case 'GET':
            if ($action === 'transactions') {
                $result = $service->getAllTransactions();
            } elseif ($action === 'locations' && $id) {
                // Get products by location
                $productLocation = new \StockManagement\Models\ProductLocation();
                $result = $productLocation->getProductsByLocation($id);
            } else {
                // Get all stock locations
                $productLocation = new \StockManagement\Models\ProductLocation();
                $result = $productLocation->getAll();
            }
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'POST':
            if ($action === 'transactions') {
                $result = $service->createTransaction($input);
                echo json_encode(['status' => 'success', 'data' => $result]);
            } else {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    }
}

// Analytics handler
function handleAnalytics($method, $id, $action, $input, $service) {
    if ($method !== 'GET' && $method !== 'POST') {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
        return;
    }
    
    switch ($action) {
        case 'usage':
            // GET /api/analytics/{productId}/usage/{locationId}?days=30
            $locationId = $_GET['locationId'] ?? null;
            $days = $_GET['days'] ?? 30;
            
            if (!$id || !$locationId) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Product ID and Location ID required']);
                return;
            }
            
            $result = $service->getUsageAnalytics($id, $locationId, $days);
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'forecast':
            if ($method === 'POST' && isset($input['custom_usage'])) {
                // Custom forecast
                $result = $service->generateForecastWithCustomUsage(
                    $input['product_id'],
                    $input['location_id'],
                    $input['custom_usage'],
                    $input['forecast_period'] ?? 30,
                    $input['lead_time'] ?? 7
                );
            } else {
                // Regular forecast
                $locationId = $_GET['locationId'] ?? null;
                $forecastPeriod = $_GET['forecast_period'] ?? 30;
                $leadTime = $_GET['lead_time'] ?? 7;
                
                if (!$id || !$locationId) {
                    http_response_code(400);
                    echo json_encode(['status' => 'error', 'message' => 'Product ID and Location ID required']);
                    return;
                }
                
                $stockForecast = new \StockManagement\Models\StockForecast();
                $result = $stockForecast->generateForecast($id, $locationId, $forecastPeriod, $leadTime);
            }
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'reorder':
            $result = $service->getReorderRecommendations();
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        case 'dashboard':
            // Dashboard summary data
            $analytics = new \StockManagement\Services\AnalyticsService();
            $result = [
                'total_products' => $analytics->getTotalProducts(),
                'total_locations' => $analytics->getTotalLocations(),
                'total_transactions' => $analytics->getTotalTransactions(),
                'low_stock_alerts' => $analytics->getLowStockProducts(),
                'recent_transactions' => $analytics->getRecentTransactions(10)
            ];
            echo json_encode(['status' => 'success', 'data' => $result]);
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Invalid analytics action']);
    }
}

?>