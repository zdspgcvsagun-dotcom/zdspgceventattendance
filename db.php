<?php
// Get DB credentials from environment variables or use defaults
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'qr_attendance');
define('DB_PORT', getenv('DB_PORT') ?: 3306);

function getDB() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        if ($conn->connect_error) {
            $test = new mysqli(DB_HOST, DB_USER, DB_PASS, '', DB_PORT);
            if ($test->connect_error) {
                echo json_encode(['success' => false, 'message' => 'Cannot connect to MySQL. Is the database running?']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Database "' . DB_NAME . '" not found. Please visit setup.php first.']);
            }
            exit;
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}
