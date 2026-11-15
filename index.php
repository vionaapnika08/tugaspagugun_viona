<?php
session_start();

//jika blm login
if (!isset($_SESSION['id'])) {
  header("location: login.php");
  exit;
}

//ambil role user yg akan login
$role = $_SESSION['role'] ?? '';

//cek role user kemudian arahkan ke  halaman sesuai dgn role yg login
switch ($role) {
    case 'admin':
        header("location: tabel.php");
        exit;

        case 'guru':
        header("location: daftar_guru.php");
    exit;

    case 'siswa':
         header("location: daftar_siswa.php");
    exit;
    
    default:
    //menghapus sessian yg ada
    session_destroy();
    header("location: login.php");
    exit;
        
}