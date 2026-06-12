<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "latihan_backend";

$conn = new mysqli($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
