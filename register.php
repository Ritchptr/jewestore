<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmpass = $_POST['confirm_password'];

    if(empty($name) || empty($email) || empty($password) || empty($confirmpass)){
        die("Semua form harus diisi");
    }

    if(strlen($password) < 8){
        echo "<script>alert('Pass Minimal 8 karakter!'); window.history.back();</script>";
        exit();
    }

    if($password !== $confirmpass){
        echo "<script>alert('Password tidak sesuai!'); window.history.back();</script>";
        exit();
    }

    $password_hashed = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    if ($conn->query($query)) {
    header("Location: login.php?success=1");
    exit();
    } else {
    echo "Gagal registrasi: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - Toko Perhiasan</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="style.css">
    </head>
    <body>

        <div class="login-container"> <form id="register-form" action="register.php" method="POST">
                <h1 class="brand-name">JeweStore</h1>
                <p>Buat akun baru Anda untuk memulai.</p>
                
                <div class="input-group">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="input-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" required>
                </div>
                

                <button type="submit" class="btn">Daftar</button>
                
                <p class="register-link">
                    Sudah punya akun? <a href="./login.php">Login di sini</a>
                </p>
        </form >
        </div>

        <script src="script.js"></script>

    </body>
</html>
