<?php

require_once "Session.php";
require_once "Buku.php";

$session = new Session();
$buku = new Buku();
$error = "";
$id = 0;

if (isset($_GET["id"]))
{
    $id = (int)$_GET["id"];
}
elseif (isset($_POST["id"]))
{
    $id = (int)$_POST["id"];
}

$dataBuku = null;
if ($id > 0)
{
    $dataBuku = $buku->cariBukuById($id);
}

$judul = $dataBuku ? $dataBuku["judul"] : "";
$penulis = $dataBuku ? $dataBuku["penulis"] : "";
$edisi = $dataBuku ? $dataBuku["edisi"] : "";
$stok = $dataBuku ? (string)$dataBuku["stok"] : "0";

if ($_SERVER["REQUEST_METHOD"] === "POST" && $dataBuku)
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
    }
    else
    {
        $buku->ubahBuku($id, $judul, $penulis, $edisi, (int)$stokInput);
        header("Location: index.php?status=ubah");
        exit;
    }

    $stok = $stokInput;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form-container">
        <div class="header-bar">
            <div>
                <h1>Ubah Data Buku</h1>
                <p class="user-info">Pengguna: <?php print htmlspecialchars($session->login_user, ENT_QUOTES, "UTF-8"); ?></p>
            </div>
            <form method="POST" action="" class="logout-form">
                <button type="submit" name="logout" value="1" class="btn btn-logout">Logout</button>
            </form>
        </div>

        <?php
        if (!$dataBuku)
        {
            print '<div class="alert alert-error">Data buku tidak ditemukan.</div>';
            print '<a href="index.php" class="btn btn-kembali">Kembali ke Daftar Buku</a>';
        }
        else
        {
            if ($error !== "")
            {
                print '<div class="alert alert-error">' . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . '</div>';
            }
        ?>
        <form method="POST" action="ubah.php?id=<?php print $id; ?>">
            <input type="hidden" name="id" value="<?php print $id; ?>">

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
                <button type="submit" class="btn btn-tambah">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-kembali">Kembali</a>
            </div>
        </form>
        <?php
        }
        ?>
    </div>
</body>
</html>
