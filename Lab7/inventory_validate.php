<?php
// Validation functions for product inventory

function validateProduct($data) {
    $errors = [];
    
    // Validate Product Name
    if (empty($data['name']) || strlen(trim($data['name'])) < 2) {
        $errors[] = "Product name must be at least 2 characters long";
    }
    
    // Validate Category
    if (empty($data['category']) || strlen(trim($data['category'])) < 2) {
        $errors[] = "Category is required";
    }
    
    // Validate Price
    if (!isset($data['price']) || !is_numeric($data['price'])) {
        $errors[] = "Price must be a valid number";
    } else {
        $price = floatval($data['price']);
        if ($price < 0) {
            $errors[] = "Price cannot be negative";
        }
    }
    
    // Validate Quantity
    if (!isset($data['quantity']) || !is_numeric($data['quantity'])) {
        $errors[] = "Quantity must be a valid number";
    } else {
        $quantity = intval($data['quantity']);
        if ($quantity < 0) {
            $errors[] = "Quantity cannot be negative";
        }
    }
    
    return $errors;
}

function sanitizeProductInput($data) {
    return [
        'name' => trim($data['name']),
        'category' => trim($data['category']),
        'price' => floatval($data['price']),
        'quantity' => intval($data['quantity'])
    ];
}
?>