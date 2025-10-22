<?php
require_once 'db_config.php';
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card text-center p-4">
        <h3 class="mb-4" style="color:#9B177E;">Create Account</h3>
        <form id="registerForm">
          <input type="text" name="username" class="form-control mb-3" placeholder="Username">
          <input type="text" name="firstname" class="form-control mb-3" placeholder="Firstname">
          <input type="text" name="lastname" class="form-control mb-3" placeholder="Lastname">
          <input type="password" name="password" class="form-control mb-3" placeholder="Password">
          <input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirm Password">
          <button type="submit" class="btn btn-primary w-100">Register</button>
          <p class="mt-3">
            <a href="login.php" class="text-decoration-none" style="color:#9B177E;">Already have an account? Login here.</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const formData = Object.fromEntries(new FormData(e.target).entries());

  if (Object.values(formData).some(v => v.trim() === '')) {
    Swal.fire('Error', 'Please fill in all fields.', 'error');
    return;
  }

  if (formData.password.length < 8) {
    Swal.fire('Error', 'Password must be at least 8 characters long.', 'error');
    return;
  }

  if (formData.password !== formData.confirm_password) {
    Swal.fire('Error', 'Passwords do not match.', 'error');
    return;
  }

  const response = await fetch('api.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ action: 'register', ...formData })
  });

  const result = await response.json();

  if (!result.success && result.message === 'Username already exists') {
    Swal.fire('Error', 'Username already exists.', 'error');
  } else if (result.success) {
    Swal.fire({
      icon: 'success',
      title: 'Registered successfully!',
      timer: 1300,
      showConfirmButton: false
    }).then(() => window.location.href = 'login.php');
  } else {
    Swal.fire('Error', result.message || 'Registration failed.', 'error');
  }
});
</script>
</body>
</html>
