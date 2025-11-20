<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = $_POST['email'];
  $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

  $query = "UPDATE users SET password='$new_password' WHERE email='$email'";
  if ($conn->query($query) && $conn->affected_rows > 0) {
    $message = "Password berhasil direset!";
  } else {
    $error = "Email tidak ditemukan!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h2>Lupa Password</h2>
    <?php 
      if (!empty($message)) echo "<p class='success'>$message</p>";
      if (!empty($error)) echo "<p class='error'>$error</p>";
    ?>
    <form method="POST">
      <input type="email" name="email" placeholder="Email terdaftar" required>
      <input type="password" name="new_password" placeholder="Password baru" required>
      <button type="submit">Reset Password</button>
      <p><a href="login.php">Kembali ke Login</a></p>
    </form>
  </div>
</body>
</html>
