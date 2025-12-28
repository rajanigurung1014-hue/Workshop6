<?php
// db.php — PDO connection (silent, throws on error) and simple CSRF helper
session_start();

$host = '127.0.0.1';
$port = 3306; // change if your my.ini shows a different port
$user = 'root';
$pass = '';
$dbname = 'student_db';

// enable debug output only when needed
$debug = false;

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
    $conn = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    if ($debug) {
        // echo "PDO connected OK\n";
    }
} catch (PDOException $e) {
    if ($debug) {
        echo "PDO failed: " . $e->getMessage() . "\n";
    }
    // stop execution to avoid using an undefined $conn
    die("Database connection error.");
}

// Simple CSRF token helper available to all pages
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function csrf_token() {
    return $_SESSION['csrf_token'] ?? '';
}

function check_csrf_token($token) {
    return hash_equals($_SESSION['csrf_token'] ?? '', $token ?? '');
}

?>

