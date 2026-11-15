<?php
$username ="root";
$password ="";
$hostname ="localhost";
$database ="db_siacad_smk";

$koneksi = mysqli_connect($hostname, $username, $password, $database);

if (!$koneksi) {
    die("koneksi gagal:" . mysqli_connect_error());   
}

return $koneksi;
?>