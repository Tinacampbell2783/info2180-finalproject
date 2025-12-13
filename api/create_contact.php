<?php
session_start();
require '../includes/db.php';

$data = json_decode(file_get_contents("php://input"), true);

$stmt = $pdo->prepare("
  INSERT INTO contacts
  (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at)
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
");

$stmt->execute([
  $data['title'],
  $data['firstname'],
  $data['lastname'],
  $data['email'],
  $data['telephone'],
  $data['company'],
  $data['type'],
  $_SESSION['user_id'],
  $_SESSION['user_id']
]);

echo json_encode(["success" => true]);
