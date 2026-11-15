<?php
/** @var mysqli $koneksi */
require_once 'koneksi.php';

// Ambil data dari form
$kode_mapel = $_POST['kode_mapel'] ?? '';
$nama_mapel = $_POST['nama_mapel'] ?? '';
$guru_id    = $_POST['id_guru'] ?? ''; // Disesuaikan dengan name="id_guru" pada form

// Simpan data mata pelajaran ke tabel 'mapel'
$sql_mapel = "INSERT INTO mapel (kode_mapel, nama_mapel, guru_id) VALUES ('$kode_mapel', '$nama_mapel', '$guru_id')";
$query_mapel = mysqli_query($koneksi, $sql_mapel);

if ($query_mapel) {
    echo "<script>alert('Data berhasil disimpan!'); window.location.href='tabel_mapel.php';</script>";  
} else {
    echo "<script>alert('Gagal menyimpan data mapel: " . addslashes(mysqli_error($koneksi)) . "'); window.location.href='tabel_mapel.php';</script>";  
}
?>