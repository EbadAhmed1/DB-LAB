<?php
require_once 'config.php';
require_once 'validate.php';

$errors = [];
$product = null;

// Validate ID parameter
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    redirect('index.php');
}

$productId = (int)$_GET['id'];

// Get categories for dropdown
try {
    $categoryQuery = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
    $existingCategories = $categoryQuery->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $existingCategories = [];
}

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

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = $_POST;
    
    // Validate input
    $errors = validateProduct($formData);
    
    if (empty($errors)) {
        $data = sanitizeProductInput($formData);
        
        try {
            // Update product record
            $updateQuery = $pdo->prepare("
                UPDATE products 
                SET name = :name, 
                    category = :category, 
                    price = :price, 
                    quantity = :quantity 
                WHERE id = :id
            ");
            
            $updateQuery->execute([
                'name' => $data['name'],
                'category' => $data['category'],
                'price' => $data['price'],
                'quantity' => $data['quantity'],
                'id' => $productId
            ]);
            
            redirect('index.php?success=updated');
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
    
    // Update product array with form data for display
    $product = array_merge($product, $formData);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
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
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Product</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?= clean($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <?php if ($product['quantity'] < LOW_STOCK_THRESHOLD): ?>
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle"></i>
                                <strong>Low Stock Alert!</strong> Current quantity is below the threshold.
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Product Name *</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="name" 
                                       name="name" 
                                       value="<?= clean($product['name']) ?>"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label for="category" class="form-label">Category *</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="category" 
                                       name="category" 
                                       value="<?= clean($product['category']) ?>"
                                       list="categoryList"
                                       required>
                                <datalist id="categoryList">
                                    <?php foreach ($existingCategories as $cat): ?>
                                        <option value="<?= clean($cat) ?>">
                                    <?php endforeach; ?>
                                </datalist>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Price (Rs.) *</label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="price" 
                                           name="price" 
                                           value="<?= clean($product['price']) ?>"
                                           step="0.01" 
                                           min="0"
                                           required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="quantity" class="form-label">Quantity *</label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="quantity" 
                                           name="quantity" 
                                           value="<?= clean($product['quantity']) ?>"
                                           min="0"
                                           required>
                                    <div class="form-text">
                                        <i class="bi bi-info-circle"></i> Low stock alert if quantity &lt; 10
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-save"></i> Update Product
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card shadow mt-3">
                    <div class="card-body">
                        <h6 class="text-muted">Product Information</h6>
                        <small class="text-muted">
                            Created: <?= date('M d, Y', strtotime($product['created_at'])) ?><br>
                            Last Updated: <?= date('M d, Y H:i', strtotime($product['updated_at'])) ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>