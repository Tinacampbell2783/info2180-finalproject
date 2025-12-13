<?php
session_start();
require '../includes/db.php';

// Set JSON header FIRST
header('Content-Type: application/json');

// Get input
$input_data = json_decode(file_get_contents("php://input"), true);

if (isset($input_data['email'])) {
    $email = filter_var($input_data['email'], FILTER_SANITIZE_EMAIL);
    $password = $input_data['password'];
} else {
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
}

// Validate database connection
if (!isset($pdo)) {
    echo json_encode(["success" => false, "message" => "Database connection error"]);
    exit;
}

// Check user
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Verify password
if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['firstname'] = $user['firstname'];
    $_SESSION['lastname'] = $user['lastname'];
    
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => "Invalid email or password"]);
}