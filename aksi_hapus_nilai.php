<?php
session_start();
require_once('koneksi.php');

$id = $_GET['id'] ?? '';

if (!empty($id)) {
    // 1. Ambil data kelas dan mapel terlebih dahulu sebelum datanya dihapus
    $q_info = mysqli_query($koneksi, "SELECT siswa.kelas, mapel.nama_mapel 
                                      FROM nilai_rapor 
                                      JOIN siswa ON siswa.id = nilai_rapor.siswa_id 
                                      JOIN mapel ON mapel.id = nilai_rapor.mapel_id 
                                      WHERE nilai_rapor.id = '$id'");
    $d_info = mysqli_fetch_assoc($q_info);
    
    $kelas = $d_info['kelas'] ?? '';
    $mapel = $d_info['nama_mapel'] ?? '';

    // 2. Jalankan proses hapus data
    $query = "DELETE FROM nilai_rapor WHERE id = '$id'";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        // 3. Redirect kembali dengan membawa parameter kelas dan mapel yang dinamis
        // (Pastikan nama file di bawah ini disesuaikan dengan nama file halaman daftar nilai kamu, misal: nilai_siswa.php atau nilai_siswa_guru rpl 1.php)
        header("Location: nilai_siswa_guru rpl 1.php?kelas=" . urlencode($kelas) . "&mapel=" . urlencode($mapel) . "&status=sukses_hapus");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
} else {
    header("Location: nilai_siswa_guru rpl 1.php");
    exit;
}
?>