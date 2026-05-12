<?php
// cart_api.php
header('Content-Type: application/json');

// Include your MySQLi connection
require_once 'DB_Connection.php';

// Check for valid connection
if (!isset($conn) || !$conn) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => "Database connection error."]);
    exit();
}

$method = $_SERVER['REQUEST_METHOD'];
$data = [];
$action = '';

// Check if the request is a POST (usually for updates or checkout)
if ($method === 'POST') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    $action = $data['action'] ?? '';
}
// Check if the request is a GET (usually for fetching initial product data)
elseif ($method === 'GET') {
    $data = $_GET;
    $action = $data['action'] ?? '';
}

if (!$action) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid action specified.']);
    exit();
}

/** * Fetches product details (name, price, image path) for a single product ID.
 * This is crucial when the client side first adds an item and needs its details.
 */
function fetchProductDetails($conn, $product_id)
{
    try {
        $sql = "SELECT p.name, p.price, GROUP_CONCAT(i.image_path ORDER BY i.id LIMIT 1) AS image_path
                FROM products p
                LEFT JOIN product_images i ON p.id = i.product_id
                WHERE p.id = ?
                GROUP BY p.id";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        $stmt->close();

        return $product;
    } catch (Exception $e) {
        // Log the error but return null to the client
        error_log("Error fetching product details: " . $e->getMessage());
        return null;
    }
}

/** * Handles the final checkout process. 
 * This is where you would validate stock, calculate the final total, 
 * insert the order into the `orders` and `order_items` tables, and clear the cart.
 */
function handleCheckout($conn, $data)
{
    // --- 1. Basic Validation ---
    $cart_items = $data['cart_items'] ?? [];
    $client_total = $data['total'] ?? 0;

    if (empty($cart_items)) {
        return ['status' => 'error', 'message' => 'Cart is empty. Cannot checkout.'];
    }

    $conn->begin_transaction();
    try {
        // --- 2. Server-side Recalculation and Stock Check (CRITICAL SECURITY STEP) ---
        // You MUST recalculate the total on the server using fresh database prices, 
        // as the client-side price is easily manipulated.

        $server_subtotal = 0;

        foreach ($cart_items as $item) {
            $product_id = $item['id'];
            $quantity = $item['quantity'];

            // Fetch current price and stock from DB
            $db_product = fetchProductDetails($conn, $product_id);

            if (!$db_product) {
                $conn->rollback();
                return ['status' => 'error', 'message' => "Product ID {$product_id} not found."];
            }

            // Assume stock check logic would go here
            // if ($quantity > $db_product['stock']) { ... return error }

            $server_subtotal += $db_product['price'] * $quantity;
        }

        // Apply server-side business logic for final total
        $TAX_RATE = 0.05;
        $SHIPPING_FEE = 300;

        $server_tax = $server_subtotal * $TAX_RATE;
        $server_shipping = $server_subtotal > 0 ? $SHIPPING_FEE : 0;
        $server_final_total = $server_subtotal + $server_tax + $server_shipping;

        // OPTIONAL: Simple total comparison check (floating point comparison must be careful)
        // if (abs($client_total - $server_final_total) > 0.01) {
        //     $conn->rollback();
        //     return ['status' => 'error', 'message' => 'Price mismatch during checkout. Please refresh your cart.'];
        // }


        // --- 3. Insert Order into Database ---
        // (Assuming you have a user_id from a session and other necessary order details)
        $user_id = 1; // Placeholder: Replace with actual $_SESSION['user_id']

        $order_sql = "INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'Pending')";
        $order_stmt = $conn->prepare($order_sql);
        $order_stmt->bind_param("id", $user_id, $server_final_total);
        $order_stmt->execute();
        $order_id = $conn->insert_id;
        $order_stmt->close();

        // --- 4. Insert Order Items ---
        $item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?, ?, ?, ?)";
        $item_stmt = $conn->prepare($item_sql);

        foreach ($cart_items as $item) {
            $db_product = fetchProductDetails($conn, $item['id']);
            $item_stmt->bind_param("isid", $order_id, $item['id'], $item['quantity'], $db_product['price']);
            $item_stmt->execute();
        }
        $item_stmt->close();

        // --- 5. Commit and Success Response ---
        $conn->commit();

        return [
            'status' => 'success',
            'message' => 'Order placed!',
            'order_id' => $order_id
        ];
    } catch (Exception $e) {
        $conn->rollback();
        // Send a generic error message, log the specific error
        error_log("Checkout Failed: " . $e->getMessage());
        return ['status' => 'error', 'message' => 'An internal server error occurred during checkout.'];
    }
}


// --- 4. API Controller ---
switch ($action) {
    case 'fetch_product':
        $product_id = $data['product_id'] ?? null;
        if (!$product_id) {
            $response = ['status' => 'error', 'message' => 'Product ID is required.'];
        } else {
            $product = fetchProductDetails($conn, $product_id);
            if ($product) {
                $response = ['status' => 'success', 'product' => $product];
            } else {
                $response = ['status' => 'error', 'message' => 'Product not found.'];
            }
        }
        break;

    case 'checkout':
        $response = handleCheckout($conn, $data);
        break;

    default:
        http_response_code(400);
        $response = ['status' => 'error', 'message' => 'Unknown action.'];
        break;
}

echo json_encode($response);
