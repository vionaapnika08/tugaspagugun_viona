<?php
/**
 * ==============================================================================
 * NAMA FILE: aksi_edit_guru.php
 * APA KODE INI: Skrip PHP untuk memproses pembaruan (UPDATE) data guru dan akun.
 * FUNGSI UTAMA: Mengambil data dari form edit guru, memperbarui database MySQL, 
 *               lalu menampilkan kotak pesan (alert) berhasil atau gagal.
 * ==============================================================================
 */

/** @var mysqli $koneksi */
require_once 'koneksi.php'; // Fungsi: Menghubungkan ke database MySQL. Sumber: file 'koneksi.php'.

// 1. Menangkap data yang dikirim dari form menggunakan metode POST
$id_user       = $_POST['id_user'] ?? '';       // Sumber: dari <input type="hidden" name="id_user">
$username      = $_POST['username'] ?? '';      // Sumber: dari <input type="text" name="username">
$password      = $_POST['password'] ?? '';      // Sumber: dari <input type="password" name="password">
$nip           = $_POST['nip'] ?? '';           // Sumber: dari <input type="text" name="nip">
$nama          = $_POST['nama'] ?? '';          // Sumber: dari <input type="text" name="nama">
$jenis_kelamin = $_POST['jenis_kelamin'] ?? ''; // Sumber: dari <input type="radio" name="jenis_kelamin">


// 2. Proses Update data kredensial akun pada tabel 'users'
if (!empty($password)) {
    // Jika password diisi, enkripsi password baru lalu update username & password
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);
    $sql_user = "UPDATE users SET username = '$username', password = '$password_hashed' WHERE id = '$id_user'";
} else {
    // Jika password kosong, hanya update username saja
    $sql_user = "UPDATE users SET username = '$username' WHERE id = '$id_user'";
}
mysqli_query($koneksi, $sql_user);


// 3. Proses Update data profil fisik pada tabel 'guru'
$sql_guru   = "UPDATE guru SET nip = '$nip', nama = '$nama', jenis_kelamin = '$jenis_kelamin' WHERE user_id = '$id_user'";
$query_guru = mysqli_query($koneksi, $sql_guru); // Fungsi: Menjalankan perintah SQL ke database.


// 4. Pengecekan hasil dan penampil pesan (Alert JavaScript)
if ($query_guru) {
    // Jika proses update berhasil, munculkan alert sukses lalu pindah ke halaman daftar guru
    echo "<script>alert('Data guru berhasil diupdate!'); window.location.href='daftar_guru2.php';</script>";  
} else {
    // Jika gagal, tampilkan pesan error dari database ke dalam alert
    echo "<script>alert('Gagal mengupdate data guru: " . addslashes(mysqli_error($koneksi)) . "'); window.location.href='daftar_guru2.php';</script>";  
}
?>