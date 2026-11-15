<?php
/**
 * ==============================================================================
 * NAMA FILE: aksi_delete_siswa.php
 * APA KODE INI: Skrip backend PHP untuk menghapus data siswa beserta akunnya.
 * FUNGSI UTAMA: Menerima parameter ID dari URL, menghapus data dari tabel 'siswa' 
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
 * FUNGSI: Mengambil nilai 'id' siswa yang dikirimkan saat tombol Delete diklik.
 * SUMBER: Diambil dari parameter URL (contoh: aksi_delete_siswa.php?id=3).
 * ============================================================================== */

$id_siswa = $_GET['id'] ?? '';


// Validasi sederhana: Jika ID kosong, hentikan proses dan kembalikan ke halaman daftar siswa
if (empty($id_siswa)) {
    echo "<script>alert('ID siswa tidak valid!'); window.location.href='daftar_siswa2.php';</script>";
    exit;
}


/* ==============================================================================
 * 2. MENGAMBIL 'user_id' UNTUK RELASI AKUN
 * FUNGSI: Mengecek dan mengambil ID akun login (user_id) yang terhubung dengan 
 *         data siswa tersebut sebelum datanya dihapus dari database.
 * SUMBER: Diambil dari tabel 'siswa' berdasarkan ID siswa yang dipilih.
 * ============================================================================== */

$query_cek = mysqli_query($koneksi, "SELECT user_id FROM siswa WHERE id = '$id_siswa'");
$data_siswa = mysqli_fetch_assoc($query_cek);
$user_id    = $data_siswa['user_id'] ?? null;


/* ==============================================================================
 * 3. PROSES PENGHAPUSAN DATA (DELETE) DARI DATABASE
 * FUNGSI: Menghapus data siswa dari tabel 'siswa' dan data akun dari tabel 'users'.
 * ============================================================================== */

// A. Menghapus data profil pada tabel 'siswa'
$hapus_siswa = mysqli_query($koneksi, "DELETE FROM siswa WHERE id = '$id_siswa'");

// B. Menghapus data kredensial login pada tabel 'users' (jika user_id ditemukan)
if ($user_id) {
    mysqli_query($koneksi, "DELETE FROM users WHERE id = '$user_id'");
}


/* ==============================================================================
 * 4. PENGECEKAN HASIL & PEMBERITAHUAN (ALERT JAVASCRIPT)
 * FUNGSI: Menampilkan kotak pesan pop-up sukses atau gagal di browser pengguna,
 *         lalu mengarahkan kembali halaman ke 'tabel.php' (atau daftar siswa).
 * ============================================================================== */

if ($hapus_siswa) {
    // Jika penghapusan database berhasil: Munculkan alert sukses
    echo "<script>alert('Data siswa dan akun berhasil dihapus!'); window.location.href='daftar_siswa2.php';</script>";
} else {
    // Jika gagal: Tampilkan pesan error dari database ke dalam alert
    echo "<script>alert('Gagal menghapus data siswa: " . addslashes(mysqli_error($koneksi)) . "'); window.location.href='daftar_siswa2.php';</script>";
}
?>