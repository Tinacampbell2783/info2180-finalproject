<?php
require '../includes/auth.php';
require '../includes/db.php';

/* Admin-only access */
if ($_SESSION['role'] !== 'Admin') {
  die("Access denied");
}

/* Fetch users */
$stmt = $pdo->query("SELECT firstname, lastname, email, role, created_at FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Users</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="nav">
  <h2>Dolphin CRM</h2>
  <div class="nav-links">
    <a href="dashboard.php">Home</a>
    <a href="new_contact.php">New Contact</a>
    <a href="logout.php">Logout</a>
  </div>
</div>

<div class="container">

  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2>Users</h2>
    <button>Add User</button>
  </div>

  <table class="table">
    <thead>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Created</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= htmlspecialchars($u['firstname'].' '.$u['lastname']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= htmlspecialchars($u['role']) ?></td>
          <td><?= date("Y-m-d", strtotime($u['created_at'])) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</div>

</body>
</html>
