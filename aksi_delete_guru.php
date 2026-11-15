<?php
/**
 * ==============================================================================
 * NAMA FILE: aksi_delete_guru.php
 * APA KODE INI: Skrip backend PHP untuk menghapus data guru beserta akunnya.
 * FUNGSI UTAMA: Menerima parameter ID dari URL, menghapus data dari tabel 'guru' 
 *               dan tabel 'users' di database, lalu mengarahkan kembali ke tabel.
 * ==============================================================================
 */

/** @var mysqli $koneksi */
require_once 'koneksi.php'; 
// KODE APA: Fungsi penghubung database.
// FUNGSI: Menghubungkan skrip PHP ini ke server database MySQL.
// SUMBER: Diambil dari file 'koneksi.php' di direktori yang sama.


/* ==============================================================================
 * 1. MENANGKAP ID DARI URL (METODE GET)
 * FUNGSI: Mengambil nilai 'id' guru yang dikirimkan saat tombol Delete diklik.
 * SUMBER: Diambil dari parameter URL (contoh: aksi_delete_guru.php?id=3).
 * ============================================================================== */

$id_guru = $_GET['id'] ?? '';


// Validasi sederhana: Jika ID kosong, hentikan proses dan kembalikan ke halaman daftar guru
if (empty($id_guru)) {
    echo "<script>alert('ID guru tidak valid!'); window.location.href='daftar_guru2.php';</script>";
    exit;
}


/* ==============================================================================
 * 2. MENGAMBIL 'user_id' UNTUK RELASI AKUN
 * FUNGSI: Mengecek dan mengambil ID akun login (user_id) yang terhubung dengan 
 *         data guru tersebut sebelum datanya dihapus dari database.
 * SUMBER: Diambil dari tabel 'guru' berdasarkan ID guru yang dipilih.
 * ============================================================================== */

$query_cek = mysqli_query($koneksi, "SELECT user_id FROM guru WHERE id = '$id_guru'");
$data_guru = mysqli_fetch_assoc($query_cek);
$user_id   = $data_guru['user_id'] ?? null;


/* ==============================================================================
 * 3. PROSES PENGHAPUSAN DATA (DELETE) DARI DATABASE
 * FUNGSI: Menghapus data guru dari tabel 'guru' dan data akun dari tabel 'users'.
 * ============================================================================== */

// A. Menghapus data profil pada tabel 'guru'
$hapus_guru = mysqli_query($koneksi, "DELETE FROM guru WHERE id = '$id_guru'");

// B. Menghapus data kredensial login pada tabel 'users' (jika user_id ditemukan)
if ($user_id) {
    mysqli_query($koneksi, "DELETE FROM users WHERE id = '$user_id'");
}


/* ==============================================================================
 * 4. PENGECEKAN HASIL & PEMBERITAHUAN (ALERT JAVASCRIPT)
 * FUNGSI: Menampilkan kotak pesan pop-up sukses atau gagal di browser pengguna,
 *         lalu mengarahkan kembali halaman ke 'daftar_guru2.php'.
 * ============================================================================== */

if ($hapus_guru) {
    // Jika penghapusan database berhasil: Munculkan alert sukses
    echo "<script>alert('Data guru dan akun berhasil dihapus!'); window.location.href='daftar_guru2.php';</script>";
} else {
    // Jika gagal: Tampilkan pesan error dari database ke dalam alert
    echo "<script>alert('Gagal menghapus data guru: " . addslashes(mysqli_error($koneksi)) . "'); window.location.href='daftar_guru2.php';</script>";
}
?>