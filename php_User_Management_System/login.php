<?php
require_once 'db_config.php';
if (isset($_SESSION['user'])) {
  if ($_SESSION['user']['is_admin'] == 1) {
    header('Location: all_users.php');
  } else {
    header('Location: index.php');
  }
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body style="background-color:#2A1458;">
<div class="container d-flex justify-content-center align-items-center vh-100">
  <div class="card p-4" style="background-color:#FFEAD8; color:#2A1458; width:400px;">
    <h3 class="text-center fw-bold mb-3" style="color:#9B177E;">Login</h3>
    <form id="loginForm">
      <input type="text" id="username" class="form-control mb-3" placeholder="Username">
      <input type="password" id="password" class="form-control mb-3" placeholder="Password">
      <button type="submit" class="btn w-100" style="background-color:#E8988A; color:#2A1458;">Login</button>
    </form>
    <div class="text-center mt-3">
      <a href="register.php" style="color:#9B177E;">Don’t have an account? Register</a>
    </div>
  </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const username = document.getElementById('username').value.trim();
  const password = document.getElementById('password').value.trim();

  if (!username || !password) {
    return Swal.fire('Error', 'All fields are required.', 'error');
  }

  const response = await fetch('api.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({action: 'login', username, password})
  });
  const result = await response.json();

  if (result.success) {
    Swal.fire('Success', result.message, 'success').then(() => {
      if (result.is_admin == 1) {
        window.location.href = 'all_users.php';
      } else {
        window.location.href = 'index.php';
      }
    });
  } else {
    Swal.fire('Error', result.message, 'error');
  }
});
</script>
</body>
</html>
