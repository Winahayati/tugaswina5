<?php
$host = "localhost";
$user = "root";
$pass = "072006";
$db   = "sika";

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>