<?php
require_once 'config/autoload.php';

use StockManagement\Core\Database;
use StockManagement\Models\Transaction;
use StockManagement\Models\ProductLocation;

try {
    $db = Database::getInstance();
    $transaction = new Transaction($db);
    $productLocation = new ProductLocation($db);
    
    echo "🔧 FIXING PRODUCT LOCATIONS FROM EXISTING TRANSACTIONS\n";
    echo str_repeat("=", 60) . "\n";
    
    // Get all transactions
    $transactions = $transaction->getAll();
    echo "Found " . count($transactions) . " transactions to process.\n\n";
    
    if (empty($transactions)) {
        echo "No transactions found.\n";
        exit;
    }
    
    $db->beginTransaction();
    
    try {
        foreach ($transactions as $trans) {
            echo "Processing Transaction ID: {$trans['id']}\n";
            echo "- Type: {$trans['type']}\n";
            echo "- Product ID: {$trans['product_id']}\n";
            echo "- Location ID: {$trans['location_id']}\n";
            echo "- Quantity: {$trans['quantity']}\n";
            
            // Check if product_location record exists
            $existing = $productLocation->getByProductAndLocation(
                $trans['product_id'], 
                $trans['location_id']
            );
            
            if ($existing) {
                // Update existing record
                $currentStock = $existing['quantity'];
                $newStock = ($trans['type'] === 'in') ? 
                    $currentStock + $trans['quantity'] : 
                    $currentStock - $trans['quantity'];
                
                echo "- Current stock: {$currentStock}\n";
                echo "- New stock: {$newStock}\n";
                
                if ($newStock < 0) {
                    echo "⚠️  Warning: Stock would be negative, setting to 0\n";
                    $newStock = 0;
                }
                
                $productLocation->updateQuantity(
                    $trans['product_id'],
                    $trans['location_id'],
                    $newStock
                );
                
                echo "✅ Updated existing record\n";
            } else {
                // Create new record (only for 'in' transactions)
                if ($trans['type'] === 'in') {
                    $productLocation->create(
                        $trans['product_id'],
                        $trans['location_id'],
                        $trans['quantity']
                    );
                    echo "✅ Created new record\n";
                } else {
                    echo "⚠️  Skipping OUT transaction (no existing stock)\n";
                }
            }
            
            echo "\n";
        }
        
        $db->commit();
        echo "🎉 Successfully processed all transactions!\n\n";
        
        // Show final product locations
        $productLocations = $productLocation->getAll();
        echo "📋 FINAL PRODUCT LOCATIONS:\n";
        echo str_repeat("-", 60) . "\n";
        
        if (!empty($productLocations)) {
            foreach($productLocations as $pl) {
                echo "Product: {$pl['product_name']} | Location: {$pl['location_name']} | Stock: {$pl['quantity']}\n";
            }
        } else {
            echo "No product locations found.\n";
        }
        
    } catch (Exception $e) {
        $db->rollback();
        throw $e;
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
?>