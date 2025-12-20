<?php
require '../includes/auth.php';
require '../includes/db.php';

// Ensure only admins can access
if ($_SESSION['role'] !== 'Admin') {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create User - Dolphin CRM</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .form-container { max-width: 400px; }
        input, select {
            width: 100%; padding: 10px; margin: 10px 0;
            border: 1px solid #ccc; border-radius: 5px;
        }
        button {
            padding: 10px 15px; background: #333; color: white;
            border: none; border-radius: 5px;
        }
        #message { margin-top: 10px; }
    </style>
</head>
<body>

<h2>Create New User</h2>

<a href="dashboard.php" style="
  display: inline-block;
  margin-bottom: 20px;
  text-decoration: none;
  color: #4a1bb9;
  font-weight: 600;
">
  ← Back to Dashboard
</a>
<div class="form-container">
    <form id="userForm">
        <input type="text" id="firstname" placeholder="First Name" required>
        <input type="text" id="lastname" placeholder="Last Name" required>

        <select id="role" required>
            <option value="">Select Role</option>
            <option value="Admin">Admin</option>
            <option value="Member">Member</option>
        </select>

        <input type="email" id="email" placeholder="Email Address" required>

        <input type="password" id="password" 
               placeholder="Password (8 chars, 1 number, 1 capital)" required>

        <button type="submit">Create User</button>
    </form>

    <div id="message"></div>
</div>

<script>
document.getElementById("userForm").addEventListener("submit", function(e){
    e.preventDefault();

    let password = document.getElementById("password").value;

    // Password validation
    if (password.length < 8 ||
        !/[A-Z]/.test(password) ||
        !/[0-9]/.test(password)) {

        document.getElementById("message").innerText = 
            "Password must be at least 8 characters, contain a number and a capital letter.";
        return;
    }

    fetch("../api/create_user.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({
            firstname: document.getElementById("firstname").value,
            lastname: document.getElementById("lastname").value,
            role: document.getElementById("role").value,
            email: document.getElementById("email").value,
            password: password
        })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById("message").innerText = data.message;

        if (data.success) {
            document.getElementById("userForm").reset();
        }
    });
});
</script>

</body>
</html>
