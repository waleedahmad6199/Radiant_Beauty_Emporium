<?php
define('DB_SERVER', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'beautyproducts');

// Establish the connection
$conn = mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME);

// Check connection status
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
