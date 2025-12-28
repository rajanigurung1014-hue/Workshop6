<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Invalid request method.";
    exit;
}

$id = $_POST['id'] ?? null;
$token = $_POST['csrf_token'] ?? '';

if ($id === null || !ctype_digit($id) || !check_csrf_token($token)) {
    echo "Invalid request.";
    exit;
}

$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->execute([$id]);

$_SESSION['flash'] = "Student deleted successfully.";
header('Location: index.php');
exit;
