<?php
$host = "sql101.epizy.com";    // host database InfinityFree
$user = "epiz_12345678";       // username database
$pass = "passwordkamu";        // password database
$db   = "epiz_12345678_dbku";  // nama database

$koneksi = mysqli_connect($host, $user, $pass, $db);

if(!$koneksi){
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>