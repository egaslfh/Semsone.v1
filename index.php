<?php
    ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);
include "service/database.php";
session_start();
$login_message ="";

if(isset($_SESSION["is_login"])){
    header("location:beranda.php");
}

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql ="SELECT * FROM member WHERE username='$username' 
    AND password='$password';";

    $result = $db->query($sql);

    if($result->num_rows > 0){
        $data = $result->fetch_assoc();
        $_SESSION = $result ->fetch_assoc();
        $_SESSION["username"] = $data["username"];
        $_SESSION["is_login"] = true;

        header("location: beranda.php");
    } else {
        echo "akun tidak ditemukan";
    }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semsone - Login</title>
    <link rel="stylesheet" href="layout/style.css"/>
</head>

<body class="login-body">

    <div class="login-wrapper">
        <div class="login-container">
            <div class="login-header">
                <img src="layout/logo.png" alt="Logo" style="width: 80px; margin-bottom: 10px;"> <h3>SEMSONE LOGIN</h3>
                <p>Silakan masuk ke akun admin Anda</p>
            </div>

            <form action="index.php" method="POST">
                <div class="input-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" placeholder="Masukkan username" name="username" required/>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" placeholder="Masukkan password" name="password" required/>
                </div>

                <button type="submit" name="login" class="btn-login">Masuk Sekarang</button>
            </form>
            
            <div class="login-footer">
                <p>&copy; 2026 Semsone Team</p>
            </div>
        </div>
    </div>

</body>
</html>