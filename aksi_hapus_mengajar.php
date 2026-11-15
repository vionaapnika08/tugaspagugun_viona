<?php
/** @var mysqli $koneksi */
// Mengambil koneksi ke database
include 'koneksi.php';

// --- 1. AMBIL ID DARI URL ($_GET) ---
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // --- 2. QUERY HAPUS DATA BERDASARKAN ID ---
    $query = "DELETE FROM mengajar WHERE id = '$id'";
    $hasil = mysqli_query($koneksi, $query);

    // --- 3. HASIL AKHIR & REDIRECT ---
    if ($hasil) {
        // Jika berhasil dihapus, tampilkan alert sukses lalu kembali ke halaman index.php
        echo "<script>alert('Data Berhasil Dihapus!'); window.location='tabel_mengajar.php';</script>";
    } else {
        // Jika gagal, tampilkan alert gagal lalu kembali ke halaman sebelumnya
        echo "<script>alert('Data Gagal Dihapus: " . mysqli_error($koneksi) . "'); window.history.back();</script>";
    }
} else {
    // Jika ID tidak valid atau tidak ditemukan di URL, kembalikan ke index.php
    header("Location: index.php");
    exit();
}
?>