<?php
require_once 'config.php';

// Get filter parameters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$lowStock = isset($_GET['low_stock']) ? true : false;

// Build query
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND name LIKE :search";
    $params['search'] = "%$search%";
}

if (!empty($category)) {
    $sql .= " AND category = :category";
    $params['category'] = $category;
}

if ($lowStock) {
    $sql .= " AND quantity < :threshold";
    $params['threshold'] = LOW_STOCK_THRESHOLD;
}

$sql .= " ORDER BY id DESC";

try {
    $query = $pdo->prepare($sql);
    $query->execute($params);
    $products = $query->fetchAll();
    
    // Get all categories for filter
    $categoryQuery = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
    $categories = $categoryQuery->fetchAll(PDO::FETCH_COLUMN);
    
    // Get low stock count
    $lowStockCount = getLowStockCount($pdo);
} catch (PDOException $e) {
    $error = "Error fetching products: " . $e->getMessage();
    $products = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .low-stock-badge { animation: pulse 2s infinite; }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">
                <i class="bi bi-box-seam"></i> Product Inventory Management
            </span>
            <?php if ($lowStockCount > 0): ?>
                <span class="badge bg-danger low-stock-badge">
                    <i class="bi bi-exclamation-triangle"></i> <?= $lowStockCount ?> Low Stock Alert
                </span>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php
                    $message = $_GET['success'];
                    if ($message == 'added') echo "Product added successfully!";
                    elseif ($message == 'updated') echo "Product updated successfully!";
                    elseif ($message == 'deleted') echo "Product deleted successfully!";
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= clean($error) ?></div>
        <?php endif; ?>

        <!-- Filter and Action Bar -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <form method="GET" action="" class="row g-3">
                            <div class="col-md-4">
                                <input type="text" 
                                       class="form-control" 
                                       name="search" 
                                       placeholder="Search products..."
                                       value="<?= clean($search) ?>">
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="category">
                                    <option value="">All Categories</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= clean($cat) ?>" <?= $category == $cat ? 'selected' : '' ?>>
                                            <?= clean($cat) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <div class="form-check mt-2">
                                    <input class="form-check-input" 
                                           type="checkbox" 
                                           name="low_stock" 
                                           id="lowStock"
                                           <?= $lowStock ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="lowStock">
                                        Low Stock Only
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-3 text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search"></i> Filter
                                </button>
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-clockwise"></i> Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Product Inventory</h3>
            <a href="add_product.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Add New Product
            </a>
        </div>

        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Stock Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($products) > 0): ?>
                                <?php foreach ($products as $product): ?>
                                    <tr <?= $product['quantity'] < LOW_STOCK_THRESHOLD ? 'class="table-warning"' : '' ?>>
                                        <td><?= clean($product['id']) ?></td>
                                        <td><strong><?= clean($product['name']) ?></strong></td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?= clean($product['category']) ?>
                                            </span>
                                        </td>
                                        <td><?= formatPrice($product['price']) ?></td>
                                        <td>
                                            <strong><?= clean($product['quantity']) ?></strong>
                                        </td>
                                        <td>
                                            <?php if ($product['quantity'] < LOW_STOCK_THRESHOLD): ?>
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-exclamation-triangle"></i> Low Stock
                                                </span>
                                            <?php elseif ($product['quantity'] < 20): ?>
                                                <span class="badge bg-warning text-dark">
                                                    <i class="bi bi-dash-circle"></i> Medium
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle"></i> In Stock
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="view_product.php?id=<?= $product['id'] ?>" 
                                               class="btn btn-sm btn-info" 
                                               title="View Details">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="edit_product.php?id=<?= $product['id'] ?>" 
                                               class="btn btn-sm btn-warning" 
                                               title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="delete_product.php?id=<?= $product['id'] ?>" 
                                               class="btn btn-sm btn-danger" 
                                               title="Delete"
                                               onclick="return confirm('Are you sure you want to delete this product?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                        <p class="mt-2">No products found</p>
                                        <a href="add_product.php" class="btn btn-primary">Add First Product</a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-3 text-muted d-flex justify-content-between">
            <small>Total Products: <?= count($products) ?></small>
            <small>Low Stock Items: <span class="text-danger fw-bold"><?= $lowStockCount ?></span></small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>