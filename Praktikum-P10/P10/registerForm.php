<?php

require_once "Login.php";
require_once "Register.php";

$login = new Login();

if ($login->isLoggedIn())
{
    header("Location: index.php");
    exit;
}

$register = new Register();
$error = "";
$nama = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST")
{
    $nama = trim($_POST["nama"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($register->register($nama, $username, $password))
    {
        header("Location: loginForm.php?status=registered");
        exit;
    }

    $error = $register->getError();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container auth-container">
        <div class="header-bar">
            <h1>Register Akun</h1>
        </div>

        <?php
        if ($error !== "")
        {
            print '<div class="alert alert-error">' . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . '</div>';
        }
        ?>

        <form method="POST" action="registerForm.php">
            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="<?php print htmlspecialchars($nama, ENT_QUOTES, "UTF-8"); ?>" required>
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php print htmlspecialchars($username, ENT_QUOTES, "UTF-8"); ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-actions">
                <button type="submit" name="register" class="btn btn-tambah">Register</button>
                <button type="reset" class="btn btn-kembali">Reset</button>
            </div>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="loginForm.php">Login</a>
        </div>
    </div>
</body>
</html>
