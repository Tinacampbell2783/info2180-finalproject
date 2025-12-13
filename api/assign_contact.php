<?php
session_start();
require '../includes/db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($_SESSION['user_id']) || empty($data['contact_id'])) {
    echo json_encode(["success" => false]);
    exit;
}

$stmt = $pdo->prepare("
    UPDATE contacts
    SET assigned_to = ?, updated_at = NOW()
    WHERE id = ?
");

$stmt->execute([
    $_SESSION['user_id'],
    $data['contact_id']
]);

echo json_encode(["success" => true]);
