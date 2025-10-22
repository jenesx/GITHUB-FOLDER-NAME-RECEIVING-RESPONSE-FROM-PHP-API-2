<?php
require_once 'db_config.php';
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg custom-navbar">
  <div class="container-fluid">
    <a class="navbar-brand text-light fw-bold" href="index.php">User Management</a>
    <a class="navbar-brand text-light fw-bold" href="all_users.php">All Users</a>
    <div class="d-flex">
      <span class="text-light me-3">Bonjour! Hello there, <?= htmlspecialchars($user['firstname']); ?>!</span>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="card text-center p-4">
    <h3 class="mb-4 text-black">Dashboard</h3>
    <p class="text-black lead">You are now logged in as <strong><?= htmlspecialchars($user['username']); ?></strong>.</p>
  </div>
</div>
</body>
</html>
