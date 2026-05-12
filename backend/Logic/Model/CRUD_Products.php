<?php
// crud_handler.php
header('Content-Type: application/json');

// --- 1. Database Connection ---
// Include the central DB connection. Path is relative to this file (Logic/Model).
require_once '../../Database/DB_Connection.php';

// Check for the MySQLi connection object
if (!isset($conn) || !$conn) {
    // If the required file didn't die() upon failure, we handle it here.
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => "Database connection object (\$conn) not found or invalid after including DB_Connection.php."]);
    exit();
}

// --- 2. Determine Request Type and Data Source ---
$method = $_SERVER['REQUEST_METHOD'];
$data = [];
$action = '';

if ($method === 'POST') {
    // POST requests (Create, Update, Delete) expect JSON payload
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    $action = $data['action'] ?? '';
} elseif ($method === 'GET') {
    // GET requests (Read) use query parameters
    $data = $_GET;
    $action = $data['action'] ?? '';
}

if (!$action) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid action specified.']);
    exit();
}

// --- 3. CRUD Functions ---

/** Handles the Create and Update operations. */
function handleCreateOrUpdate($conn, $data)
{
    $conn->begin_transaction(); // Start transaction

    try {
        $isUpdate = ($data['action'] === 'update');
        $id = $data['id'] ?? null;
        $name = $data['name'] ?? null;
        $brand = $data['brand'] ?? null;
        $price = $data['price'] ?? 0.0;
        $pack_size = $data['pack_size'] ?? null;
        $stock = $data['stock'] ?? 0;
        $description = $data['description'] ?? null;
        $rating = $data['rating'] ?? 0.0;
        $image_paths = $data['image_paths'] ?? null; // Comma-separated string

        if (!$id || !$name) {
            return ['status' => 'error', 'message' => 'Product ID and Name are required.'];
        }

        if ($isUpdate) {
            $sql = "UPDATE products SET 
                        name = ?, brand = ?, price = ?, pack_size = ?, 
                        stock = ?, description = ?, rating = ?
                    WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdsisds", $name, $brand, $price, $pack_size, $stock, $description, $rating, $id);
            $stmt->execute();
            $stmt->close();
            $message = "Product ID $id updated successfully.";

            // Clear old images first
            $conn->query("DELETE FROM product_images WHERE product_id = '{$conn->real_escape_string($id)}'");
        } else { // Create
            $sql = "INSERT INTO products (id, name, brand, price, pack_size, stock, description, rating)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdsisds", $id, $name, $brand, $price, $pack_size, $stock, $description, $rating);
            $stmt->execute();
            $stmt->close();
            $message = "Product ID $id created successfully.";
        }

        // Handle Images (Insert)
        if (!empty($image_paths)) {
            $image_array = array_filter(array_map('trim', explode(',', $image_paths)));
            $img_sql = "INSERT INTO product_images (product_id, image_path) VALUES (?, ?)";
            $img_stmt = $conn->prepare($img_sql);

            // Bind and execute inside the loop to ensure the image path variable exists
            foreach ($image_array as $imagePath) {
                $imagePath = trim($imagePath);
                if ($imagePath !== '') {
                    $img_stmt->bind_param("ss", $id, $imagePath);
                    $img_stmt->execute();
                }
            }

            $img_stmt->close();
        }

        $conn->commit(); // Commit transaction
        return ['status' => 'success', 'message' => $message];
    } catch (Exception $e) {
        $conn->rollback(); // Rollback on error
        return ['status' => 'error', 'message' => "Database error: " . $e->getMessage()];
    }
}


/** Reads all products or a single product with images. */
function handleRead($conn, $data)
{
    try {
        if ($data['action'] === 'read_single') {
            $id = $data['id'] ?? null;
            if (!$id) {
                return ['status' => 'error', 'message' => 'Product ID is required for single read.'];
            }

            // Fetch product details
            $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->bind_param("s", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();
            $stmt->close();

            if (!$product) {
                return ['status' => 'error', 'message' => 'Product not found.'];
            }

            // Fetch image paths
            $img_stmt = $conn->prepare("SELECT image_path FROM product_images WHERE product_id = ?");
            $img_stmt->bind_param("s", $id);
            $img_stmt->execute();
            $img_result = $img_stmt->get_result();
            $images = [];
            while ($row = $img_result->fetch_assoc()) {
                $images[] = $row['image_path'];
            }
            $img_stmt->close();

            $product['image_paths'] = implode(', ', $images); // Combine into a comma-separated string for the form

            return ['status' => 'success', 'product' => $product];
        } else { // Read All
            // Read All with optional sorting
            // Accept sort_by and order from client but whitelist allowed columns to avoid SQL injection.
            $allowed = [
                'name' => 'p.name',
                'price' => 'p.price',
                'pack_size' => 'p.pack_size',
                'packSize' => 'p.pack_size',
                'brand' => 'p.brand',
                'rating' => 'p.rating'
            ];

            $sortBy = $data['sort_by'] ?? 'name';
            $order = strtoupper($data['order'] ?? 'ASC');

            $order = ($order === 'DESC') ? 'DESC' : 'ASC';
            $orderBy = $allowed[$sortBy] ?? 'p.name';

            $sql = "SELECT p.*, GROUP_CONCAT(i.image_path) AS image_paths
                    FROM products p
                    LEFT JOIN product_images i ON p.id = i.product_id
                    GROUP BY p.id
                    ORDER BY {$orderBy} {$order}";

            $result = $conn->query($sql);
            $products = [];
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }

            return ['status' => 'success', 'products' => $products];
        }
    } catch (Exception $e) {
        return ['status' => 'error', 'message' => "Database error: " . $e->getMessage()];
    }
}

/** Deletes a product. CASCADE DELETE ensures images are removed too. */
function handleDelete($conn, $data)
{
    try {
        $id = $data['id'] ?? null;
        if (!$id) {
            return ['status' => 'error', 'message' => 'Product ID is required for deletion.'];
        }

        $sql = "DELETE FROM products WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $stmt->close();
            return ['status' => 'success', 'message' => "Product ID $id deleted successfully."];
        } else {
            $stmt->close();
            return ['status' => 'error', 'message' => "Product ID $id not found."];
        }
    } catch (Exception $e) {
        return ['status' => 'error', 'message' => "Database error: " . $e->getMessage()];
    }
}


// --- 4. Main Controller ---
switch ($action) {
    case 'create':
    case 'update':
        $response = handleCreateOrUpdate($conn, $data);
        break;
    case 'read':
    case 'read_single':
        $response = handleRead($conn, $data);
        break;
    case 'delete':
        $response = handleDelete($conn, $data);
        break;
    default:
        http_response_code(400);
        $response = ['status' => 'error', 'message' => 'Unknown action.'];
        break;
}

echo json_encode($response);
