<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tunulis";

// Membuat koneksi
$koneksi = new mysqli("localhost", "root","", "tunulis", "3308");

// Cek error
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>