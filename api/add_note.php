<?php
session_start();
require '../includes/db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (
    empty($data['contact_id']) ||
    empty($data['comment']) ||
    empty($_SESSION['user_id'])
) {
    echo json_encode(["success" => false]);
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO notes (contact_id, comment, created_by, created_at)
    VALUES (?, ?, ?, NOW())
");

$stmt->execute([
    $data['contact_id'],
    $data['comment'],
    $_SESSION['user_id']
]);

echo json_encode(["success" => true]);
