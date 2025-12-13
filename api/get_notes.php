<?php
require '../includes/db.php';

$contact_id = $_GET['contact_id'] ?? null;

if (!$contact_id) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("
    SELECT n.comment, n.created_at, u.firstname, u.lastname
    FROM notes n
    JOIN users u ON n.created_by = u.id
    WHERE n.contact_id = ?
    ORDER BY n.created_at DESC
");
$stmt->execute([$contact_id]);

$notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($notes);
