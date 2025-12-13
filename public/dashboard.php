<?php
require '../includes/auth.php';
require '../includes/db.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dolphin CRM - Dashboard</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="nav">
  <h2>Dolphin CRM</h2>
  <div class="nav-links">
    <?php if ($_SESSION['role'] === 'Admin'): ?>
      <a href="users.php">Users</a>
    <?php endif; ?>
    <a href="logout.php">Logout</a>
  </div>
</div>


<div class="container">

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
  <h2>Dashboard</h2>

  <div class="action-buttons">
    <?php if ($_SESSION['role'] === 'Admin'): ?>
      <a href="new_user.php" class="btn secondary">Add User</a>
    <?php endif; ?>
    <a href="new_contact.php" class="btn primary">Add Contact</a>
  </div>
</div>



  <div class="filters" style="margin-bottom:20px;">
  <strong>Filter by:</strong>
  <button onclick="loadContacts('all')">All</button>
  <button onclick="loadContacts('Sales Lead')">Sales Leads</button>
  <button onclick="loadContacts('Support')">Support</button>
  <button onclick="loadContacts('assigned')">Assigned to me</button>
</div>

  <div id="contacts"></div>

</div>

<script>
function loadContacts(filter) {
  fetch("../api/get_contacts.php?filter=" + filter)
    .then(res => res.json())
    .then(data => {

      if (data.length === 0) {
        document.getElementById("contacts").innerHTML =
          "<p>No contacts found.</p>";
        return;
      }

      let output = `
        <table class="table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Company</th>
              <th>Type</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
      `;

      data.forEach(c => {
        output += `
          <tr>
            <td><strong>${c.title} ${c.firstname} ${c.lastname}</strong></td>
            <td>${c.email}</td>
            <td>${c.company ?? ''}</td>
            <td>
              <span class="tag ${c.type === 'Sales Lead' ? 'sales' : 'support'}">
                ${c.type}
              </span>
            </td>
            <td>
              <a href="contact.php?id=${c.id}">View</a>
            </td>
          </tr>
        `;
      });

      output += `
          </tbody>
        </table>
      `;

      document.getElementById("contacts").innerHTML = output;
    });
}


// Load all contacts on page load
loadContacts('all');
</script>

</body>
</html>
