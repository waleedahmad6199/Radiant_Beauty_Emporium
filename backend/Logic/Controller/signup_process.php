<?php
header('Content-Type: application/json');
include __DIR__ . '/../../Database/DB_Connection.php';

// --- Utility: Send JSON response ---
function sendJson($status, $message)
{
    echo json_encode(['status' => $status, 'message' => $message]);
    exit;
}

// --- Check request method ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJson('error', 'Invalid request method.');
}

// --- Get and sanitize input ---
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';

// --- Validate input ---
if (empty($username) || empty($email) || empty($phone) || empty($password)) {
    sendJson('error', 'All fields are required.');
}

if (strlen($username) < 3) {
    sendJson('error', 'Full name must be at least 3 characters long.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendJson('error', 'Invalid email format.');
}

if (!preg_match('/^\d{10,15}$/', $phone)) {
    sendJson('error', 'Invalid phone number format. Must be 10–15 digits.');
}

if (strlen($password) < 6) {
    sendJson('error', 'Password must be at least 6 characters long.');
}

// --- Check if email or phone already exists ---
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
$stmt->bind_param("ss", $email, $phone);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    sendJson('error', 'An account with this email or phone number already exists.');
}
$stmt->close();

// --- Insert user if not existing ---
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, email, phone, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $username, $email, $phone, $hashedPassword);

if ($stmt->execute()) {
    sendJson('success', 'Account created successfully! Redirecting to login...');
} else {
    sendJson('error', 'Database error: ' . $conn->error);
}

$stmt->close();
$conn->close();
