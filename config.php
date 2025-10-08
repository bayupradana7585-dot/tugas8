<?php
$koneksi = new mysqli("localhost", "xiirpl3-18", "0085691822", "db_xiirpl3-18_2");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

session_start();
?>

