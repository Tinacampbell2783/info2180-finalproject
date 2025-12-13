<?php
require '../includes/auth.php';
require '../includes/db.php';

/* Get users for Assigned To dropdown */
$stmt = $pdo->query("SELECT id, firstname, lastname FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
  <title>New Contact</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="nav">
  <h2>Dolphin CRM</h2>
  <div class="nav-links">
    <a href="dashboard.php">Home</a>
    <a href="logout.php">Logout</a>
  </div>
</div>

<div class="container">

  <h2>New Contact</h2>

  <div class="contact-details">

    <form id="contactForm">

      <label>Title</label>
      <select name="title">
        <option>Mr</option>
        <option>Ms</option>
        <option>Mrs</option>
        <option>Dr</option>
      </select>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
        <div>
          <label>First Name</label>
          <input type="text" name="firstname" required>
        </div>

        <div>
          <label>Last Name</label>
          <input type="text" name="lastname" required>
        </div>
      </div>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
        <div>
          <label>Email</label>
          <input type="email" name="email" required>
        </div>

        <div>
          <label>Telephone</label>
          <input type="text" name="telephone">
        </div>
      </div>

      <label>Company</label>
      <input type="text" name="company">

      <label>Type</label>
      <select name="type">
        <option>Sales Lead</option>
        <option>Support</option>
      </select>

      <label>Assigned To</label>
      <select name="assigned_to">
        <?php foreach ($users as $u): ?>
          <option value="<?= $u['id'] ?>">
            <?= htmlspecialchars($u['firstname'].' '.$u['lastname']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <div style="text-align:right; margin-top:20px;">
        <button type="submit">Save</button>
      </div>

    </form>

  </div>
</div>

<script>
document.getElementById("contactForm").addEventListener("submit", function(e) {
  e.preventDefault();

  const formData = Object.fromEntries(new FormData(this));

  fetch("../api/create_contact.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(formData)
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      window.location.href = "dashboard.php";
    } else {
      alert("Error creating contact");
    }
  });
});
</script>

</body>
</html>
