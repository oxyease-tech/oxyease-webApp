<?php
// -- DATABASE CONFIGURATION ----------------------
define('DB_HOST', 'localhost');
define('DB_USER', 'oxyease');
define('DB_PASS', 'Claretcup@143');
define('DB_NAME', 'oxyease');

// -- APP LOGINS ----------------------------------
define('APP_USERNAME', 'admin');
define('APP_PASSWORD', 'oxyease2026');

// -- CONNECTION POOL -----------------------------
function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
?>