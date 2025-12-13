<?php
require '../includes/auth.php';
require '../includes/db.php';

$contact_id = $_GET['id'] ?? null;
if (!$contact_id) {
    die("Contact not found");
}

// Fetch contact details
$stmt = $pdo->prepare("
    SELECT c.*, u.firstname AS assigned_first, u.lastname AS assigned_last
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
    <style>
        body { font-family: Arial, sans-serif; }
        .note { border: 1px solid #ddd; padding: 10px; margin: 10px 0; }
    </style>
</head>
<body>

<a href="dashboard.php">← Back to Dashboard</a>

<h2><?= htmlspecialchars($contact['title'].' '.$contact['firstname'].' '.$contact['lastname']) ?></h2>

<p><strong>Email:</strong> <?= htmlspecialchars($contact['email']) ?></p>
<p><strong>Company:</strong> <?= htmlspecialchars($contact['company']) ?></p>
<p><strong>Type:</strong> <?= htmlspecialchars($contact['type']) ?></p>
<p><strong>Assigned To:</strong>
    <?= $contact['assigned_first']
        ? htmlspecialchars($contact['assigned_first'].' '.$contact['assigned_last'])
        : 'Unassigned' ?>
</p>

<hr>
<button id="assignBtn">Assign to Me</button>

<h3>Notes</h3>
<div id="notes"></div>

<form id="noteForm">
    <textarea name="comment" required></textarea><br><br>
    <button type="submit">Add Note</button>
</form>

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
