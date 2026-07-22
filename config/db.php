
<?php
// Define global root path dynamically
if (in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1', '::1'])) {
    define('ROOT_PATH', '/think-twice');
} else {
    // On the live server, we are at the domain root, so we use an empty string
    // This prevents the '//public' protocol-relative URL bug that breaks CSS!
    define('ROOT_PATH', '');
}
define('BASE_URL', 'https://thinktwice.werevu.co.ke'); // Live domain for callbacks

// Database configuration
if (in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1', '::1'])) {
    $host = "localhost";
    $dbname = "think-twice";
    $username = "root";
    $password = "";
} else {
    // Live database credentials
    $host = "localhost"; // Usually localhost even on live cPanel/hosting
    $dbname = "thinktwice";
    $username = "bentito";
    $password = "Ben17872";
}

try {
    // Create PDO connection
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // Set error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Optional: echo "Connected successfully";
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

