<?php

require_once "Session.php";
require_once "Buku.php";

$session = new Session();
$buku = new Buku();

if (isset($_GET["aksi"]) && $_GET["aksi"] === "hapus" && isset($_GET["id"]))
{
    $idHapus = (int)$_GET["id"];
    if ($idHapus > 0)
    {
        $buku->hapusBuku($idHapus);
    }
    header("Location: index.php?status=hapus");
    exit;
}

$daftarBuku = $buku->tampilBuku();
$pesanStatus = "";

if (isset($_GET["status"]))
{
    if ($_GET["status"] === "tambah")
    {
        $pesanStatus = "Data buku berhasil ditambahkan.";
    }
    elseif ($_GET["status"] === "ubah")
    {
        $pesanStatus = "Data buku berhasil diperbarui.";
    }
    elseif ($_GET["status"] === "hapus")
    {
        $pesanStatus = "Data buku berhasil dihapus.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Buku Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header-bar">
            <div>
                <h1>Daftar Buku Perpustakaan</h1>
                <p class="user-info">Selamat datang, <?php print htmlspecialchars($session->login_user, ENT_QUOTES, "UTF-8"); ?></p>
            </div>
            <div class="header-actions">
                <a href="tambah.php" class="btn btn-tambah">+ Tambah Buku</a>
                <form method="POST" action="" class="logout-form">
                    <button type="submit" name="logout" value="1" class="btn btn-logout">Logout</button>
                </form>
            </div>
        </div>

        <?php
        if ($pesanStatus !== "")
        {
            print '<div class="alert alert-success">' . htmlspecialchars($pesanStatus, ENT_QUOTES, "UTF-8") . '</div>';
        }
        ?>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Edisi</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (count($daftarBuku) === 0)
                    {
                        print '<tr><td colspan="6" class="empty-state">Belum ada data buku.</td></tr>';
                    }
                    else
                    {
                        foreach ($daftarBuku as $row)
                        {
                            $id = (int)$row["id"];
                            $judul = htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8");
                            $penulis = htmlspecialchars($row["penulis"], ENT_QUOTES, "UTF-8");
                            $edisi = htmlspecialchars($row["edisi"], ENT_QUOTES, "UTF-8");
                            $stok = (int)$row["stok"];

                            print "<tr>";
                            print "<td>" . $id . "</td>";
                            print "<td>" . $judul . "</td>";
                            print "<td>" . $penulis . "</td>";
                            print "<td>" . $edisi . "</td>";
                            print "<td>" . $stok . "</td>";
                            print '<td><div class="aksi-group">';
                            print '<a href="ubah.php?id=' . $id . '" class="btn btn-ubah">Ubah</a>';
                            print '<a href="index.php?aksi=hapus&amp;id=' . $id . '" class="btn btn-hapus" data-judul="' . $judul . '" onclick="return konfirmasiHapus(this);">Hapus</a>';
                            print "</div></td>";
                            print "</tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function konfirmasiHapus(element)
    {
        var judul = element.getAttribute("data-judul");
        return confirm("Apakah Anda yakin ingin menghapus buku \"" + judul + "\"?");
    }
    </script>
</body>
</html>
