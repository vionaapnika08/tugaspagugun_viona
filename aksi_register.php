<?php
// Panggil koneksi ke database
require "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data kredensial
    $username = trim($_POST['username']);
    $password =$_POST['password'];
    $role     =$_POST['role'];

    // Validasi sederhana jika ada field wajib yang kosong
    if (empty($username) || empty($password) || empty($role)) {
        echo "<script>
            alert('Mohon isi semua data kredensial!');
            window.history.back();
        </script>";
        exit;
    }

    // Hash password demi keamanan
    $password_hashed = password_hash($password, PASSWORD_BCRYPT);

    // Cek apakah username sudah pernah terdaftar
    $stmt_check =$koneksi->prepare("SELECT id FROM users WHERE username = ?");
    $stmt_check->bind_param("s", $username);$stmt_check->execute();
    $result_check =$stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        echo "<script>
            alert('Username sudah digunakan, silakan pakai username lain!');
            window.history.back();
        </script>";
        exit;
    }

    // 1. Simpan data akun ke tabel `users`
    $stmt_user =$koneksi->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt_user->bind_param("sss", $username, $password_hashed,$role);

    if ($stmt_user->execute()) {
        // Dapatkan ID dari user yang baru terdaftar
        $user_id =$koneksi->insert_id;

        // 2. Simpan detail profil berdasarkan role
        if ($role === 'siswa') {
            $nama_siswa    = trim($_POST['nama_siswa']);
            $nis           = trim($_POST['nis']);
            $kelas         = trim($_POST['kelas']);
            $jenis_kelamin =$_POST['jenis_kelamin'] ?? null;

            $stmt_siswa =$koneksi->prepare("INSERT INTO siswa (user_id, nama_siswa, nis, kelas, jenis_kelamin) VALUES (?, ?, ?, ?, ?)");
            $stmt_siswa->bind_param("issss", $user_id,$nama_siswa, $nis,$kelas, $jenis_kelamin);$stmt_siswa->execute();

        } elseif ($role === 'guru') {
            $nama_guru     = trim($_POST['nama']); // Sesuai atribut name="nama" di form
            $nip           = trim($_POST['nip']);
            $jenis_kelamin =$_POST['jenis_kelamin'] ?? null;

            $stmt_guru =$koneksi->prepare("INSERT INTO guru (user_id, nama, nip, jenis_kelamin) VALUES (?, ?, ?, ?)");
            $stmt_guru->bind_param("isss", $user_id, $nama_guru,$nip, $jenis_kelamin);$stmt_guru->execute();
        }

        // Pesan sukses dan arahkan ke halaman login
        echo "<script>
            alert('Registrasi berhasil! Silakan login.');
            window.location.href = 'login.php';
        </script>";
    } else {
        echo "<script>
            alert('Registrasi gagal, terjadi kesalahan sistem!');
            window.history.back();
        </script>";
    }
} else {
    // Jika mencoba akses langsung tanpa POST
    header("Location: form_register.php");
    exit;
}
?>