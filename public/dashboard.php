<?php
// Include authentication check to ensure user is logged in
require '../includes/auth.php';

// Include database connection
require '../includes/db.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dolphin CRM - Dashboard</title>

  <!-- Main stylesheet for consistent UI styling across the application -->
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<!-- =======================
     TOP NAVIGATION BAR
     Displays application name and role-based navigation links
     ======================= -->
<div class="nav">
  <h2>Dolphin CRM</h2>

  <div class="nav-links">
    <!-- Users link is only visible to Admin users -->
    <?php if ($_SESSION['role'] === 'Admin'): ?>
      <a href="users.php">Users</a>
    <?php endif; ?>

    <!-- Logout link available to all authenticated users -->
    <a href="logout.php">Logout</a>
  </div>
</div>

<!-- =======================
     MAIN DASHBOARD CONTENT
     ======================= -->
<div class="container">

  <!-- Dashboard header and action buttons -->
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <h2>Dashboard</h2>

    <!-- Action buttons (role-based visibility) -->
    <div class="action-buttons">
      <!-- Only Admin users can add new system users -->
      <?php if ($_SESSION['role'] === 'Admin'): ?>
        <a href="new_user.php" class="btn secondary">Add User</a>
      <?php endif; ?>

      <!-- All users can add new contacts -->
      <a href="new_contact.php" class="btn primary">Add Contact</a>
    </div>
  </div>

  <!-- =======================
       CONTACT FILTER OPTIONS
       ======================= -->
  <div class="filters" style="margin-bottom:20px;">
    <strong>Filter by:</strong>

    <!-- Filter buttons call loadContacts() with different criteria -->
    <button onclick="loadContacts('all')">All</button>
    <button onclick="loadContacts('Sales Lead')">Sales Leads</button>
    <button onclick="loadContacts('Support')">Support</button>
    <button onclick="loadContacts('assigned')">Assigned to me</button>
  </div>

  <!-- Container where contact list/table will be dynamically inserted -->
  <div id="contacts"></div>

</div>

<!-- =======================
     JAVASCRIPT SECTION
     Handles fetching and displaying contacts dynamically
     ======================= -->
<script>
/**
 * Fetches contacts from the backend API based on filter criteria
 * and renders them in a table format.
 */
function loadContacts(filter) {
  fetch("../api/get_contacts.php?filter=" + filter)
    .then(res => res.json())
    .then(data => {

      // Display message if no contacts are returned
      if (data.length === 0) {
        document.getElementById("contacts").innerHTML =
          "<p>No contacts found.</p>";
        return;
      }

      // Build contacts table dynamically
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

      // Loop through contact records
      data.forEach(c => {
        output += `
          <tr>
            <td><strong>${c.title} ${c.firstname} ${c.lastname}</strong></td>
            <td>${c.email}</td>
            <td>${c.company ?? ''}</td>
            <td>
              <!-- Contact type styled using badges -->
              <span class="tag ${c.type === 'Sales Lead' ? 'sales' : 'support'}">
                ${c.type}
              </span>
            </td>
            <td>
              <!-- Link to individual contact details page -->
              <a href="contact.php?id=${c.id}">View</a>
            </td>
          </tr>
        `;
      });

      output += `
          </tbody>
        </table>
      `;

      // Inject generated table into the page
      document.getElementById("contacts").innerHTML = output;
    });
}

// Automatically load all contacts when the page loads
loadContacts('all');
</script>

</body>
</html>
