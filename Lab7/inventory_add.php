<?php
require_once 'config.php';
require_once 'validate.php';

$errors = [];
$formData = [];

// Get categories for dropdown
try {
    $categoryQuery = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category");
    $existingCategories = $categoryQuery->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $existingCategories = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = $_POST;
    
    // Validate input
    $errors = validateProduct($formData);
    
    if (empty($errors)) {
        $data = sanitizeProductInput($formData);
        
        try {
            // Insert new product
            $query = $pdo->prepare("
                INSERT INTO products (name, category, price, quantity) 
                VALUES (:name, :category, :price, :quantity)
            ");
            
            $query->execute([
                'name' => $data['name'],
                'category' => $data['category'],
                'price' => $data['price'],
                'quantity' => $data['quantity']
            ]);
            
            redirect('index.php?success=added');
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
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
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Product</h4>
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

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Product Name *</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="name" 
                                       name="name" 
                                       value="<?= isset($formData['name']) ? clean($formData['name']) : '' ?>"
                                       placeholder="Enter product name"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label for="category" class="form-label">Category *</label>
                                <input type="text" 
                                       class="form-control" 
                                       id="category" 
                                       name="category" 
                                       value="<?= isset($formData['category']) ? clean($formData['category']) : '' ?>"
                                       placeholder="Enter category"
                                       list="categoryList"
                                       required>
                                <datalist id="categoryList">
                                    <?php foreach ($existingCategories as $cat): ?>
                                        <option value="<?= clean($cat) ?>">
                                    <?php endforeach; ?>
                                </datalist>
                                <div class="form-text">
                                    Select from existing: 
                                    <?php foreach ($existingCategories as $cat): ?>
                                        <span class="badge bg-secondary"><?= clean($cat) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Price (Rs.) *</label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="price" 
                                           name="price" 
                                           value="<?= isset($formData['price']) ? clean($formData['price']) : '' ?>"
                                           step="0.01" 
                                           min="0"
                                           placeholder="0.00"
                                           required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="quantity" class="form-label">Quantity *</label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="quantity" 
                                           name="quantity" 
                                           value="<?= isset($formData['quantity']) ? clean($formData['quantity']) : '' ?>"
                                           min="0"
                                           placeholder="0"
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
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Add Product
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>