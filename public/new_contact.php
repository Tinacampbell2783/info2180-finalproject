<?php
require '../includes/auth.php';
require '../includes/db.php';
?>

<!DOCTYPE html>
<html>
<head>
  <title>Create Contact</title>
</head>
<body>

<h2>Create New Contact</h2>

<form id="contactForm">
  <input type="text" name="title" placeholder="Title" required><br><br>
  <input type="text" name="firstname" placeholder="First Name" required><br><br>
  <input type="text" name="lastname" placeholder="Last Name" required><br><br>
  <input type="email" name="email" placeholder="Email" required><br><br>
  <input type="text" name="telephone" placeholder="Telephone"><br><br>
  <input type="text" name="company" placeholder="Company"><br><br>

  <select name="type">
    <option value="Sales Lead">Sales Lead</option>
    <option value="Support">Support</option>
  </select><br><br>

  <button type="submit">Save</button>
</form>

<p id="msg"></p>

<script>
document.getElementById("contactForm").addEventListener("submit", function(e) {
  e.preventDefault();

  fetch("../api/create_contact.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(Object.fromEntries(new FormData(this)))
  })
  .then(res => res.json())
  .then(data => {
    document.getElementById("msg").textContent =
      data.success ? "Contact created!" : data.message;
  });
});
</script>

</body>
</html>
