<?php

require_once "Session.php";
require_once "Buku.php";

$session = new Session();
$buku = new Buku();
$error = "";
$judul = "";
$penulis = "";
$edisi = "";
$stok = "0";

if ($_SERVER["REQUEST_METHOD"] === "POST")
{
    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $edisi = trim($_POST["edisi"] ?? "");
    $stokInput = trim($_POST["stok"] ?? "");

    if ($judul === "" || $penulis === "" || $edisi === "" || $stokInput === "")
    {
        $error = "Semua field wajib diisi.";
    }
    elseif (!is_numeric($stokInput) || (int)$stokInput < 0)
    {
        $error = "Stok harus berupa angka 0 atau lebih.";
        $stok = $stokInput;
    }
    else
    {
        $buku->tambahBuku($judul, $penulis, $edisi, (int)$stokInput);
        header("Location: index.php?status=tambah");
        exit;
    }

    if ($error !== "")
    {
        $stok = $stokInput;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form-container">
        <div class="header-bar">
            <div>
                <h1>Tambah Buku Baru</h1>
                <p class="user-info">Pengguna: <?php print htmlspecialchars($session->login_user, ENT_QUOTES, "UTF-8"); ?></p>
            </div>
            <form method="POST" action="" class="logout-form">
                <button type="submit" name="logout" value="1" class="btn btn-logout">Logout</button>
            </form>
        </div>

        <?php
        if ($error !== "")
        {
            print '<div class="alert alert-error">' . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . '</div>';
        }
        ?>

        <form method="POST" action="tambah.php">
            <div class="form-group">
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul" value="<?php print htmlspecialchars($judul, ENT_QUOTES, "UTF-8"); ?>" required>
            </div>

            <div class="form-group">
                <label for="penulis">Penulis</label>
                <input type="text" id="penulis" name="penulis" value="<?php print htmlspecialchars($penulis, ENT_QUOTES, "UTF-8"); ?>" required>
            </div>

            <div class="form-group">
                <label for="edisi">Edisi</label>
                <input type="text" id="edisi" name="edisi" value="<?php print htmlspecialchars($edisi, ENT_QUOTES, "UTF-8"); ?>" required>
            </div>

            <div class="form-group">
                <label for="stok">Stok</label>
                <input type="number" id="stok" name="stok" min="0" value="<?php print htmlspecialchars($stok, ENT_QUOTES, "UTF-8"); ?>" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-tambah">Simpan</button>
                <a href="index.php" class="btn btn-kembali">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>
