<?php
// FILE: ../../Logic/Controller/FetchProducts.php

require_once '../../Database/DB_Connection.php';

$sql = "
    SELECT 
        p.id AS product_id,
        p.name,
        p.brand,
        p.pack_size,
        p.price,
        p.stock,
        p.rating,
        p.description,
        pi.image_path
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id
    ORDER BY p.id
";

$result = $conn->query($sql);

if (!$result) {
    error_log('❌ Product Query failed: ' . $conn->error);
    return [];
}

$products = [];

// Group images by product
while ($row = $result->fetch_assoc()) {
    $id = $row['product_id'];

    if (!isset($products[$id])) {
        $products[$id] = [
            'id' => $row['product_id'],
            'name' => $row['name'],
            'brand' => $row['brand'],
            'packSize' => $row['pack_size'],
            'price' => (float)$row['price'],
            'rating' => (float)$row['rating'],
            'description' => $row['description'],
            'stock' => (int)$row['stock'],
            'images' => []
        ];
    }

    if (!empty($row['image_path'])) {
        $products[$id]['images'][] = $row['image_path'];
    }
}

// Format final array
$formattedProducts = array_map(function ($product) {
    $images = $product['images'];
    $mainImage = count($images) > 0 ? $images[0] : '../../Lib/listings/default.png';
    $thumbnails = array_slice($images, 1);

    return [
        'id' => $product['id'],
        'name' => $product['name'],
        'brand' => $product['brand'],
        'packSize' => $product['packSize'],
        'price' => $product['price'],
        'rating' => $product['rating'],
        'description' => $product['description'],
        'stock' => $product['stock'],
        'image' => $mainImage,
        'thumbnails' => $thumbnails
    ];
}, array_values($products));

return $formattedProducts;
