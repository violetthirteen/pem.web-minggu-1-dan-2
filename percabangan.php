<?php 
// contoh variabel pada php
$nama = "Andi";
$nilai = 102;

if ($nilai >= 80 && $nilai <= 100) {
    $pesan = "Selamat $nama, nilai Anda adalah A.";   
} elseif ($nilai >= 70 && $nilai < 80) {
    $pesan = "Selamat $nama, nilai Anda adalah B.";
} elseif ($nilai >= 60 && $nilai < 70) {
    $pesan = "Selamat $nama, nilai Anda adalah C.";
}elseif ($nilai >= 50 && $nilai < 60) {
    $pesan = "Selamat $nama, nilai Anda adalah D.";
} else {
    $pesan = "Maaf $nama, Nilai Anda adalah E.";
}
 
echo "<br>$pesan</br>";