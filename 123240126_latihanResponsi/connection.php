<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "penerbangan";

$connection = mysqli_connect($host, $user, $pass, $dbname );

if (!$connection) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>