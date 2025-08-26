<?php
require_once 'config/autoload.php';

use StockManagement\Core\Database;
use StockManagement\Models\ProductLocation;
use StockManagement\Models\Product;
use StockManagement\Models\Location;
use StockManagement\Models\Transaction;

try {
    $db = Database::getInstance();
    
    // Check product locations
    $pl = new ProductLocation($db);
    $productLocations = $pl->getAll();
    echo "Total product locations: " . count($productLocations) . "\n";
    
    if (!empty($productLocations)) {
        echo "\nProduct Locations Data:\n";
        foreach($productLocations as $item) {
            echo "ID: {$item['id']}, Product: {$item['product_name']}, Location: {$item['location_name']}, Qty: {$item['quantity']}\n";
        }
    } else {
        echo "No product locations found.\n";
        
        // Check if we have products and locations
        $product = new Product($db);
        $location = new Location($db);
        $transaction = new Transaction($db);
        
        $products = $product->getAll();
        $locations = $location->getAll();
        $transactions = $transaction->getAll();
        
        echo "\nProducts count: " . count($products) . "\n";
        echo "Locations count: " . count($locations) . "\n";
        echo "Transactions count: " . count($transactions) . "\n";
        
        if (!empty($products)) {
            echo "\nProducts:\n";
            foreach($products as $p) {
                echo "- {$p['name']} (ID: {$p['id']})\n";
            }
        }
        
        if (!empty($locations)) {
            echo "\nLocations:\n";
            foreach($locations as $l) {
                echo "- {$l['name']} (ID: {$l['id']})\n";
            }
        }
        
        if (!empty($transactions)) {
            echo "\nRecent Transactions:\n";
            foreach(array_slice($transactions, 0, 5) as $t) {
                echo "- Type: {$t['type']}, Qty: {$t['quantity']}, Product ID: {$t['product_id']}, Location ID: {$t['location_id']}\n";
            }
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>