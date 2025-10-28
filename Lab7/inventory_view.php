<?php
require_once 'config.php';

// Validate ID parameter
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    redirect('index.php');
}

$productId = (int)$_GET['id'];

// Fetch product record
try {
    $query = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $query->execute(['id' => $productId]);
    $product = $query->fetch();
    
    if (!$product) {
        redirect('index.php');
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Calculate stock status
$stockStatus = 'In Stock';
$stockClass = 'success';
if ($product['quantity'] < LOW_STOCK_THRESHOLD) {
    $stockStatus = 'Low Stock';
    $stockClass = 'danger';
} elseif ($product['quantity'] < 20) {
    $stockStatus = 'Medium Stock';
    $stockClass = 'warning';
}

// Calculate total value
$totalValue = $product['price'] * $product['quantity'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Product Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a href="index.php" class="navbar-brand">
                <i class="bi bi-box-seam"></i> Product Inventory Management
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="bi bi-info-circle"></i> Product Details</h4>
                        <span class="badge bg-<?= $stockClass ?> fs-6">
                            <?= $stockStatus ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <?php if ($product['quantity'] < LOW_STOCK_THRESHOLD): ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                <strong>Low Stock Alert!</strong> 
                                This product needs to be restocked soon. Current quantity: <strong><?= $product['quantity'] ?></strong>
                            </div>
                        <?php endif; ?>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold text-muted">Product ID:</div>
                            <div class="col-md-8"><?= clean($product['id']) ?></div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold text-muted">Product Name:</div>
                            <div class="col-md-8 fs-5"><strong><?= clean($product['name']) ?></strong></div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold text-muted">Category:</div>
                            <div class="col-md-8">
                                <span class="badge bg-secondary fs-6">
                                    <?= clean($product['category']) ?>
                                </span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold text-muted">Price:</div>
                            <div class="col-md-8">
                                <span class="text-success fs-5 fw-bold">
                                    <?= formatPrice($product['price']) ?>
                                </span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold text-muted">Quantity in Stock:</div>
                            <div class="col-md-8">
                                <span class="fs-5 fw-bold text-<?= $stockClass ?>">
                                    <?= clean($product['quantity']) ?> units
                                </span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold text-muted">Total Value:</div>
                            <div class="col-md-8">
                                <span class="text-primary fs-5 fw-bold">
                                    <?= formatPrice($totalValue) ?>
                                </span>
                                <small class="text-muted d-block">
                                    (Price × Quantity)
                                </small>
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold text-muted">Created On:</div>
                            <div class="col-md-8">
                                <?= date('F d, Y', strtotime($product['created_at'])) ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold text-muted">Last Updated:</div>
                            <div class="col-md-8">
                                <?= date('F d, Y - h:i A', strtotime($product['updated_at'])) ?>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back to List
                            </a>
                            <div>
                                <a href="edit_product.php?id=<?= $product['id'] ?>" class="btn btn-warning">
                                    <i class="bi bi-pencil"></i> Edit Product
                                </a>
                                <a href="delete_product.php?id=<?= $product['id'] ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this product?')">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stock Status Legend -->
                <div class="card shadow mt-3">
                    <div class="card-body">
                        <h6 class="text-muted mb-3">Stock Status Legend</h6>
                        <div class="d-flex gap-3">
                            <span class="badge bg-danger">Low Stock: &lt; 10 units</span>
                            <span class="badge bg-warning text-dark">Medium Stock: 10-19 units</span>
                            <span class="badge bg-success">In Stock: ≥ 20 units</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>