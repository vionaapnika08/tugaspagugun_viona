<?php
// Panggil koneksi database
/** @var mysqli $koneksi */
require_once('koneksi.php');

// Cek apakah tombol dengan name="tambah2" sudah ditekan
if (isset($_POST['tambah2'])) {
    
    // 1. Ambil data dari form
    $nip           = mysqli_real_escape_string($koneksi, $_POST['nip']);$nama          = mysqli_real_escape_string($koneksi,$_POST['nama']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);$username      = mysqli_real_escape_string($koneksi,$_POST['username']);
    $password      = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password agar aman
    $role          =$_POST['role']; // Bernilai 'guru' dari input hidden

    // 2. Masukkan data kredensial akun terlebih dahulu ke tabel `users`
    $sql_user = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')";
    $query_user = mysqli_query($koneksi,$sql_user);

    if ($query_user) {
        // 3. Ambil ID dari user yang baru saja berhasil dibuat di tabel `users`
        $user_id_baru = mysqli_insert_id($koneksi);

        // 4. Masukkan data profil ke tabel `guru` dengan menyertakan `user_id`
        $sql_guru = "INSERT INTO guru (user_id, nip, nama, jenis_kelamin) 
                     VALUES ('$user_id_baru', '$nip', '$nama', '$jenis_kelamin')";
        $query_guru = mysqli_query($koneksi,$sql_guru);

        if ($query_guru) {
            // Jika sukses di kedua tabel, kembalikan ke halaman tabel data
            header("Location: daftar_guru2.php?status=sukses");
            exit();
        } else {
            // Jika gagal simpan ke tabel guru
            echo "Gagal menyimpan data ke tabel guru: " . mysqli_error($koneksi);
        }
    } else {
        // Jika gagal simpan ke tabel users
        echo "Gagal membuat akun user: " . mysqli_error($koneksi);
    }

} else {
    // Jika file diakses secara langsung tanpa lewat tombol simpan
    header("Location: daftar_guru2.php");
    exit();
}
?>