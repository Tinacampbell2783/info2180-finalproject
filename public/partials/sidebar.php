<div class="sidebar">
  <h3 class="sidebar-title">Dolphin CRM</h3>

  <nav class="sidebar-nav">
    <a href="dashboard.php">Home</a>
    <a href="new_contact.php">New Contact</a>

    <?php if ($_SESSION['role'] === 'Admin'): ?>
      <a href="users.php">Users</a>
    <?php endif; ?>

    <a href="logout.php" class="logout">Logout</a>
  </nav>
</div>
