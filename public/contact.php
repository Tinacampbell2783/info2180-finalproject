<?php
require '../includes/auth.php';
require '../includes/db.php';

$contact_id = $_GET['id'] ?? null;
if (!$contact_id) {
    die("Contact not found");
}

/* Fetch contact details */
$stmt = $pdo->prepare("
    SELECT c.*, 
           u.firstname AS assigned_first, 
           u.lastname AS assigned_last
    FROM contacts c
    LEFT JOIN users u ON c.assigned_to = u.id
    WHERE c.id = ?
");
$stmt->execute([$contact_id]);
$contact = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contact) {
    die("Contact not found");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Contact Details</title>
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

  <a href="dashboard.php">← Back to Dashboard</a>

  <div class="contact-details">

    <!-- HEADER -->
    <div class="contact-header">
      <div>
        <h2>
          <?= htmlspecialchars($contact['title'].' '.$contact['firstname'].' '.$contact['lastname']) ?>
        </h2>
        <small>
          Created on <?= date("F j, Y", strtotime($contact['created_at'])) ?>
        </small>
      </div>

      <div class="actions">
        <button id="assignBtn">Assign to me</button>
      </div>
    </div>

    <!-- INFO GRID -->
    <div class="info-grid">
      <div class="info-box">
        <strong>Email</strong><br>
        <?= htmlspecialchars($contact['email']) ?>
      </div>

      <div class="info-box">
        <strong>Telephone</strong><br>
        <?= htmlspecialchars($contact['telephone'] ?? '') ?>
      </div>

      <div class="info-box">
        <strong>Company</strong><br>
        <?= htmlspecialchars($contact['company'] ?? '') ?>
      </div>

      <div class="info-box">
        <strong>Assigned To</strong><br>
        <?= $contact['assigned_first']
          ? htmlspecialchars($contact['assigned_first'].' '.$contact['assigned_last'])
          : 'Unassigned' ?>
      </div>
    </div>

    <!-- NOTES -->
    <div class="notes-container">
      <h3>Notes</h3>

      <div id="notes"></div>

      <form id="noteForm">
        <textarea name="comment" placeholder="Add a note about this contact" required></textarea>
        <button type="submit">Add Note</button>
      </form>
    </div>

  </div>
</div>

<script>
function loadNotes() {
  fetch("../api/get_notes.php?contact_id=<?= $contact_id ?>")
    .then(res => res.json())
    .then(data => {
      let output = "";

      if (data.length === 0) {
        output = "<p>No notes yet.</p>";
      } else {
        data.forEach(n => {
          output += `
            <div class="note">
              <strong>${n.firstname} ${n.lastname}</strong><br>
              ${n.comment}<br>
              <small>${n.created_at}</small>
            </div>
          `;
        });
      }

      document.getElementById("notes").innerHTML = output;
    });
}

document.getElementById("noteForm").addEventListener("submit", function(e) {
  e.preventDefault();

  fetch("../api/add_note.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      contact_id: <?= $contact_id ?>,
      comment: this.comment.value
    })
  })
  .then(res => res.json())
  .then(() => {
    this.reset();
    loadNotes();
  });
});

document.getElementById("assignBtn").addEventListener("click", function () {
  fetch("../api/assign_contact.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      contact_id: <?= $contact_id ?>
    })
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      location.reload();
    }
  });
});

loadNotes();
</script>

</body>
</html>
