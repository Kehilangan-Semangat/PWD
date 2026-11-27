<?php
require_once "Kucing.php";
require_once "Anjing.php";

$kucing = new Kucing();
$kucing->setNama("Mochi");
$kucing->setUmur(2);

$anjing = new Anjing();
$anjing->setNama("Bobi");
$anjing->setUmur(3);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Hewan</title>
</head>
<body>
    <h2>Data Hewan</h2>
    <p>
        <?php
        print "Nama: " . $kucing->getNama() . "<br>";
        print "Umur: " . $kucing->getUmur() . " tahun<br>";
        print "Jenis: " . get_class($kucing) . "<br>";
        print "Suara: " . $kucing->getSuara();
    ?>
    </p>
    <p>
        <?php
        print "Nama: " . $anjing->getNama() . "<br>";
        print "Umur: " . $anjing->getUmur() . " tahun<br>";
        print "Jenis: " . get_class($anjing) . "<br>";
        print "Suara: " . $anjing->getSuara();
        ?>
    </p>
</body>
</html>