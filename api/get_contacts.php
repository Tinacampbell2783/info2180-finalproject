<?php
require '../includes/auth.php';
require '../includes/db.php';

$filter = $_GET['filter'] ?? 'all';
$user_id = $_SESSION['user_id'];

$query = "SELECT contacts.*, 
         CONCAT(users.firstname, ' ', users.lastname) AS assigned_to_name
         FROM contacts
         LEFT JOIN users ON contacts.assigned_to = users.id";

$params = [];

if ($filter === "Sales Lead") {
    $query .= " WHERE contacts.type = ?";
    $params[] = "Sales Lead";
}
else if ($filter === "Support") {
    $query .= " WHERE contacts.type = ?";
    $params[] = "Support";
}
else if ($filter === "assigned") {
    $query .= " WHERE contacts.assigned_to = ?";
    $params[] = $user_id;
}

// Fetch results
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($contacts);
  ?>