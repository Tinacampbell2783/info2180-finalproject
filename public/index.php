<!DOCTYPE html>
<html>
<head>
  <title>Dolphin CRM – Login</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<!-- TOP BAR -->
<div class="nav">
  <h2>Dolphin CRM</h2>
</div>

<!-- LOGIN CARD -->
<div class="login-wrapper">
  <div class="login-card">
    <h2>Login</h2>

    <form id="loginForm" action="javascript:void(0);">
      <input type="email" name="email" placeholder="Email address" autocomplete="email" required>
      <input type="password" name="password" placeholder="Password" autocomplete="current-password" required>
      <button type="submit">Login</button>
    </form>

    <p id="error" class="login-error"></p>
  </div>
</div>

<footer>
  Copyright © 2025 Dolphin CRM
</footer>

<script>
document.getElementById("loginForm").addEventListener("submit", function (e) {
  e.preventDefault();

  const data = Object.fromEntries(new FormData(this));

  fetch("../api/login.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(data)
  })
  .then(res => res.json())
  .then(response => {
    if (response.success) {
      window.location.href = "dashboard.php";
    } else {
      document.getElementById("error").innerText = response.message || "Invalid credentials";
    }
  })
  .catch(err => {
    document.getElementById("error").innerText = "Login error";
  });
});
</script>

</body>
</html>