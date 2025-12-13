<?php
require '../includes/auth.php';
require '../includes/db.php';

if ($_SESSION['role'] !== 'Admin') {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

$firstname = trim($data["firstname"]);
$lastname  = trim($data["lastname"]);
$email     = trim($data["email"]);
$role      = $data["role"];
$password  = $data["password"];

// Check if email exists
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->rowCount() > 0) {
    echo json_encode(["success" => false, "message" => "Email already exists"]);
    exit();
}

// Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (firstname, lastname, email, password, role, created_at)
                       VALUES (?, ?, ?, ?, ?, NOW())");

$success = $stmt->execute([$firstname, $lastname, $email, $hashed, $role]);

if ($success) {
    echo json_encode(["success" => true, "message" => "User created successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to create user"]);
}
  ?>