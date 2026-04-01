<?php

// simulasi login
// variabel username dan password
// maks coba login 3x

$uname = "admin";
$spword = "12345";
$maks = 3;
$coba = 0;

// simulasi input user
$input_uname = "admin";
$input_pass  = "12345";

while ($coba < $maks) {

    if ($input_uname == $uname && $input_pass == $spword) {
        echo "Login berhasil<br>";
        break;
    } else {
        $coba++;
        echo "Login gagal. Percobaan ke-$coba<br>";
    }

    if ($coba == $maks) {
        echo "Akun diblokir";
    }
}
