<?php
require_once '../../Database/DB_Connection.php';

// Detect if this script was requested directly (AJAX/API) or included by a template
$isDirectRequest = basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME']);

if (!isset($_GET['id']) || empty($_GET['id'])) {
    if ($isDirectRequest) {
        echo json_encode(["success" => false, "message" => "Missing product ID"]);
        exit;
    }

    // When included, provide variables for the template to use
    $error = "Missing product ID";
    $product = null;
    return;
}

$productId = $_GET['id'];

$sql = "
    SELECT 
        p.id AS product_id,
        p.name,
        p.brand,
        p.pack_size,
        p.price,
        p.rating,
        p.stock,
        p.description,
        pi.image_path
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id
    WHERE p.id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $productId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    if ($isDirectRequest) {
        echo json_encode(["success" => false, "message" => "Product not found"]);
        exit;
    }

    $error = "Product not found";
    $product = null;
    return;
}

$product = null;
$images = [];

while ($row = $result->fetch_assoc()) {
    if (!$product) {
        $product = [
            'id' => $row['product_id'],
            'name' => $row['name'],
            'brand' => $row['brand'],
            'packSize' => $row['pack_size'],
            'price' => (float) $row['price'],
            'rating' => (float) $row['rating'],
            'description' => $row['description'],
            'inStock' => ((int)$row['stock'] > 0),
            'images' => []
        ];
    }

    if (!empty($row['image_path'])) {
        $images[] = "../../" . ltrim($row['image_path'], '/');
    }
}

// Normalize images into a comma-separated string for both template and JS
$product['images'] = count($images) > 0 ? implode(',', $images) : '../../Lib/listings/default.png';
$product['main_image'] = explode(',', $product['images'])[0];

// If this file was called directly (AJAX), return JSON. If it was included, leave $product for the template.
if ($isDirectRequest) {
    echo json_encode(["success" => true, "product" => $product]);
    exit;
}
