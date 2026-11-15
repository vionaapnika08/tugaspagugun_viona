<?php
/**
 * ==============================================================================
 * NAMA FILE: aksi_edit_siswa.php
 * APA KODE INI: Skrip backend PHP untuk memproses pembaruan data siswa dan akunnya.
 * FUNGSI UTAMA: Menerima data dari form edit siswa, memperbarui database MySQL, 
 *               lalu menampilkan pop-up alert JavaScript dan mengalihkan halaman.
 * ==============================================================================
 */

/** @var mysqli $koneksi */
require_once 'koneksi.php'; 
// KODE APA: Fungsi penghubung database.
// FUNGSI: Menghubungkan file PHP ini ke server database MySQL.
// SUMBER: Diambil dari file 'koneksi.php' di direktori yang sama.


/* ==============================================================================
 * 1. MENANGKAP DATA DARI FORM (METODE POST)
 * FUNGSI: Mengambil data yang diketik/dipilih pengguna di kotak-kotak form HTML.
 * SUMBER: Diambil dari atribut name="..." di file 'form_edit_siswa.php'.
 * ============================================================================== */

$id_user       = $_POST['id_user'] ?? '';       
// Sumber: Dari input tersembunyi <input type="hidden" name="id_user">

$username      = $_POST['username'] ?? '';      
// Sumber: Dari kotak teks <input type="text" name="username">

$password      = $_POST['password'] ?? '';      
// Sumber: Dari kotak password <input type="password" name="password">

$nis           = $_POST['nis'] ?? '';           
// Sumber: Dari kotak teks NIS <input type="text" name="nis">

$nama_siswa    = $_POST['nama_siswa'] ?? '';    
// Sumber: Dari kotak teks nama <input type="text" name="nama_siswa">

$kelas         = $_POST['kelas'] ?? '';         
// Sumber: Dari kotak teks kelas <input type="text" name="kelas">

$jenis_kelamin = $_POST['jenis_kelamin'] ?? ''; 
// Sumber: Dari pilihan radio button <input type="radio" name="jenis_kelamin">


/* ==============================================================================
 * 2. PROSES UPDATE DATA AKUN PADA TABEL 'users'
 * FUNGSI: Memperbarui username dan/atau password login siswa di database.
 * ============================================================================== */

if (!empty($password)) {
    // Jika password diisi: Enkripsi password baru menggunakan password_hash()
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);
    $sql_user = "UPDATE users SET username = '$username', password = '$password_hashed' WHERE id = '$id_user'";
} else {
    // Jika password kosong: Hanya update username saja tanpa mengubah password lama
    $sql_user = "UPDATE users SET username = '$username' WHERE id = '$id_user'";
}
mysqli_query($koneksi, $sql_user); // Menjalankan query update tabel users ke database


/* ==============================================================================
 * 3. PROSES UPDATE DATA PROFIL PADA TABEL 'siswa'
 * FUNGSI: Memperbarui informasi NIS, nama, kelas, dan jenis kelamin siswa.
 * SUMBER DATA: Variabel $nis, $nama_siswa, $kelas, $jenis_kelamin, dan $id_user.
 * ============================================================================== */

$sql_siswa   = "UPDATE siswa SET nis = '$nis', nama_siswa = '$nama_siswa', kelas = '$kelas', jenis_kelamin = '$jenis_kelamin' WHERE user_id = '$id_user'";
$query_siswa = mysqli_query($koneksi, $sql_siswa); 
// KODE APA: Fungsi eksekusi query MySQL.
// FUNGSI: Mengirim perintah SQL UPDATE ke database untuk tabel siswa.


/* ==============================================================================
 * 4. PENGECEKAN HASIL & PEMBERITAHUAN (ALERT JAVASCRIPT)
 * FUNGSI: Menampilkan kotak pesan pop-up sukses/gagal di browser pengguna,
 *         lalu mengarahkan kembali ke halaman tabel siswa ('tabel.php').
 * ============================================================================== */

if ($query_siswa) {
    // Jika proses database berhasil: Munculkan alert sukses
    echo "<script>alert('Data siswa berhasil diupdate!'); window.location.href='daftar_siswa2.php';</script>";  
} else {
    // Jika proses database gagal: Tampilkan pesan error dari MySQL ke dalam alert
    echo "<script>alert('Gagal mengupdate data siswa: " . addslashes(mysqli_error($koneksi)) . "'); window.location.href='daftar_siswa2.php';</script>";  
}
?>