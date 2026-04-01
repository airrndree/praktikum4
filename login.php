<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $data = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$pass'");
    $cek = mysqli_num_rows($data);

    if ($cek > 0) {
        $_SESSION['username'] = $user;
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Login berhasil');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
/* Hydrangea Theme */
.bg-hydrangea-purple { background-color: #E6E6FA; }
.bg-hydrangea-green { background-color: #F0FFF0; }
.bg-hydrangea-white { background-color: #e6e6fa71;}
.text-hydrangea-purple { color: #9370DB; }
.text-brown { color: #bfbfef;}
.text-hydrangea-green { color: #32CD32; }
.border-hydrangea-purple { border-color: #9370DB; }
.border-hydrangea-green { border-color: #32CD32; }

/* Video */
.video-background {
    position: absolute;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: -1;
}
.hero-overlay {
    background: rgba(240, 255, 240, 0.131);
    position: absolute;
    width: 100%;
    height: 100%;
}

/* Form */
.container {
    position: relative;
    z-index: 1;
    width: 320px;
    margin: 120px auto;
    padding: 25px;
    border-radius: 15px;
    backdrop-filter: blur(8px);
    background-color: #ffffffc9;
    text-align: center;
}

input {
    width: 90%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #9370DB;
}

button {
    padding: 10px 20px;
    border: none;
    background-color: #9370DB;
    color: white;
    border-radius: 8px;
    cursor: pointer;
}

button:hover {
    background-color: #7a5cc5;
}
</style>

</head>
<body>

<video autoplay muted loop class="video-background">
    <source src="video.mp4" type="video/mp4">
</video>

<div class="hero-overlay"></div>

<div class="container">
    <h2 class="text-hydrangea-purple">Login</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login">Masuk</button>
    </form>
    <p>Belum punya akun? <a href="register.php">Daftar</a></p>
</div>

</body>
</html>