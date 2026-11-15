<?php
require_once 'koneksi.php' ; 
session_start();

$user = $_POST['username'];
$pass = $_POST['password'];

$sql = "SELECT users.*, COALESCE(siswa.nama_siswa, guru.nama) AS nama, siswa.kelas, guru.id AS guru_id, guru.nama AS nama_guru
FROM users 
LEFT JOIN siswa ON users.id = siswa.user_id
LEFT JOIN guru ON users.id = guru.user_id
WHERE users.username = '$user'
";
$query = (mysqli_query($koneksi , $sql));
$user = mysqli_fetch_assoc($query);

// Mengecek apakah data user ada dan password-nya cocok
if ($user && password_verify($pass,$user['password'])) {
    // Membuat var session standar
    $_SESSION['id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['login'] = true;

    // TAMBAHKAN INI KHUSUS UNTUK GURU AGAR KELAS & MAPELNYA TERBACA
    if (!empty($user['guru_id'])) {
        $_SESSION['guru_id'] = $user['guru_id'];       // Digunakan untuk relasi ke tabel mengajar
        $_SESSION['nama_guru'] = $user['nama_guru']; // Digunakan untuk sapaan nama guru
    }

    // Jika siswa
    if (!empty($user['kelas'])) {
        $_SESSION['siswa_id'] = $user['id'];
        $_SESSION['nama_siswa'] = $user['nama_siswa'];
        $_SESSION['kelas'] = $user['kelas'];
    }

    // Beralih ke halaman index atau daftar kelas guru
    // Jika rolenya guru, bisa diarahkan langsung ke daftar_kelas_guru.php
    if ($user['role'] == 'guru') {
        header("location: daftar_kelas_guru.php");
    } else {
        header("location: index.php");
    }
    exit;

} else {
    echo "<script>
    alert('Username atau password salah !');
    window.location='login.php';
    </script>";
}
?>