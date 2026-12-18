<?php

require_once "Login.php";

$login = new Login();

if ($login->isLoggedIn())
{
    header("Location: index.php");
    exit;
}

$error = "";
$username = "";
$pesanStatus = "";

if (isset($_GET["status"]))
{
    if ($_GET["status"] === "registered")
    {
        $pesanStatus = "Registrasi berhasil. Silakan login.";
    }
    elseif ($_GET["status"] === "logout")
    {
        $pesanStatus = "Anda telah berhasil logout.";
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST")
{
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($login->login($username, $password))
    {
        header("Location: index.php");
        exit;
    }

    $error = $login->getError();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container auth-container">
        <div class="header-bar">
            <h1>Login Perpustakaan</h1>
        </div>

        <?php
        if ($pesanStatus !== "")
        {
            print '<div class="alert alert-success">' . htmlspecialchars($pesanStatus, ENT_QUOTES, "UTF-8") . '</div>';
        }
        if ($error !== "")
        {
            print '<div class="alert alert-error">' . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . '</div>';
        }
        ?>

        <form method="POST" action="loginForm.php">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php print htmlspecialchars($username, ENT_QUOTES, "UTF-8"); ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-actions">
                <button type="submit" name="login" class="btn btn-tambah">Login</button>
                <button type="reset" class="btn btn-kembali">Reset</button>
            </div>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="registerForm.php">Register</a>
        </div>
    </div>
</body>
</html>
