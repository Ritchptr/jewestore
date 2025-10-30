<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
</head>
<body>
  <h2>Selamat datang, <?= htmlspecialchars($_SESSION['user_name']); ?>!</h2>
  <p>Anda berhasil login.</p>
  <a href="logout.php">Logout</a>
</body>
</html>
