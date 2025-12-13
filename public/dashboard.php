<?php
require '../includes/auth.php';
require '../includes/db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dolphin CRM - Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .nav { background: #333; padding: 10px; color: white; }
        .filters { margin: 20px 0; }
        .contact-card {
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="nav">
    <h2>Dolphin CRM Dashboard</h2>
    <a href="new_contact.php"style="color:white;">Add Contact</a>
    <a href="logout.php" style="color:white; float:right;">Logout</a>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['firstname'] ?? 'User'); ?> </p>
</div>

<div class="filters">
    <button onclick="loadContacts('all')">All Contacts</button>
    <button onclick="loadContacts('Sales Lead')">Sales Leads</button>
    <button onclick="loadContacts('Support')">Support</button>
    <button onclick="loadContacts('assigned')">Assigned to Me</button>
</div>

<div id="contacts"></div>

<script>
function loadContacts(filter) {
    fetch("../api/get_contacts.php?filter=" + filter)
    .then(res => res.json())
    .then(data => {
        let output = "";
        if (data.length === 0) {
            output = "<p>No contacts found.</p>";
        } else {
            data.forEach(c => {
                output += `
                    <div class="contact-card">
                        <a href="contact.php?id=${c.id}">
                            <strong>${c.title} ${c.firstname} ${c.lastname}</strong>
                        </a><br>
                        Email: ${c.email}<br>
                        Company: ${c.company}<br>
                        Type: ${c.type}<br>
                        Assigned To: ${c.assigned_to_name ?? 'Unassigned'}
                    </div>
                `;
            });
        }
        document.getElementById("contacts").innerHTML = output;
    });
}

// Load all contacts on page load
loadContacts('all');
</script>

</body>
</html>