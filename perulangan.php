<?php

$tanggal_lahir = 1;   // 1–31
$bulan_lahir   = 1;   // 1–12
$angka_favorit = ;

for ($i = 1; $i <= 31; $i++) {

    echo "Angka : $i";

    if ($i == $tanggal_lahir) {
        echo " Ini Tanggal Lahir";
    }

    if ($i == $bulan_lahir) {
        echo " Ini Bulan Lahir";
    }

    if ($i == $angka_favorit) {
        echo " Ini Angka Favorit";
    }

    echo "<br>";
}
