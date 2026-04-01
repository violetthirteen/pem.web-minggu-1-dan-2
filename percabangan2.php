<?php 
// contoh variabel pada php
$nama = "Andi";
$nilai = 102;

if ($nilai < 0 || $nilai > 100) {
    echo "Nilai tidak valid";
} else {
    if ($nilai >= 90) {
        echo "Nilai Anda A<br>";
    } elseif ($nilai >= 80) {
        echo "Nilai Anda B<br>";
    } elseif ($nilai >= 70) {
        echo "Nilai Anda C<br>";
    } elseif ($nilai >= 60) {
        echo "Nilai Anda D<br>";
    } else {
        echo "Nilai Anda E<br>";
    }

    echo "Selamat $nama, nilai Anda adalah $nilai";
}
