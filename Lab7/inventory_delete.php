<?php
require_once 'config.php';

// Validate ID parameter
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    redirect('index.php');
}

$productId = (int)$_GET['id'];

try {
    // Check if product exists
    $checkQuery = $pdo->prepare("SELECT name FROM products WHERE id = :id");
    $checkQuery->execute(['id' => $productId]);
    $product = $checkQuery->fetch();
    
    if (!$product) {
        redirect('index.php');
    }
    
    // Delete the product
    $deleteQuery = $pdo->prepare("DELETE FROM products WHERE id = :id");
    $deleteQuery->execute(['id' => $productId]);
    
    redirect('index.php?success=deleted');
    
} catch (PDOException $e) {
    die("Error deleting product: " . $e->getMessage());
}
?>