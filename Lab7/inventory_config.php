<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'inventory_management');
define('DB_USER', 'root');
define('DB_PASS', '');

// Low stock threshold
define('LOW_STOCK_THRESHOLD', 10);

// Create PDO connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Helper function for redirecting
function redirect($url) {
    header("Location: $url");
    exit();
}

// Helper function for sanitizing output
function clean($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Function to get low stock count
function getLowStockCount($pdo) {
    $query = $pdo->prepare("SELECT COUNT(*) as count FROM products WHERE quantity < :threshold");
    $query->execute(['threshold' => LOW_STOCK_THRESHOLD]);
    $result = $query->fetch();
    return $result['count'];
}

// Function to format currency
function formatPrice($price) {
    return 'Rs. ' . number_format($price, 2);
}
?>