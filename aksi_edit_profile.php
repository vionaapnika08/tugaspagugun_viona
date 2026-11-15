<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'koneksi.php';

$role     = $_SESSION['role'] ?? 'siswa';
$username = $_SESSION['username'] ?? '';

// Ambil ID user dari tabel users
$stmt_user = $koneksi->prepare("SELECT id FROM users WHERE username = ?");
$stmt_user->bind_param("s", $username);
$stmt_user->execute();
$user_data = $stmt_user->get_result()->fetch_assoc();
$user_id   = $user_data['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // A. Update Role Guru
    if ($role === 'guru') {
        $nip_baru      = trim($_POST['nip'] ?? '');
        $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';

        $stmt = $koneksi->prepare("UPDATE guru SET nip = ?, jenis_kelamin = ? WHERE user_id = ?");
        $stmt->bind_param("ssi", $nip_baru, $jenis_kelamin, $user_id);
        $stmt->execute();
        
        $_SESSION['nip'] = $nip_baru;

    // B. Update Role Siswa
    } elseif ($role === 'siswa') {
        $nis_baru      = trim($_POST['nis'] ?? '');
        $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';

        $stmt = $koneksi->prepare("UPDATE siswa SET nis = ?, jenis_kelamin = ? WHERE user_id = ?");
        $stmt->bind_param("ssi", $nis_baru, $jenis_kelamin, $user_id);
        $stmt->execute();
        
        $_SESSION['nis'] = $nis_baru;

    // C. Update Role Admin
    } elseif ($role === 'admin') {
        $nama_baru = trim($_POST['nama'] ?? '');
        if (!empty($nama_baru)) {
            $stmt = $koneksi->prepare("UPDATE users SET nama = ? WHERE id = ?");
            $stmt->bind_param("si", $nama_baru, $user_id);
            $stmt->execute();
            $_SESSION['nama'] = $nama_baru;
        }
    }

    // D. Update Password (Berlaku untuk SEMUA Role jika diisi)
    if (!empty($_POST['password_baru'])) {
        $password_baru   = $_POST['password_baru'];
        $password_simpan = password_hash($password_baru, PASSWORD_DEFAULT);
        
        $stmt_pass = $koneksi->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt_pass->bind_param("si", $password_simpan, $user_id);
        $stmt_pass->execute();
    }

    // Redirect kembali ke form edit dengan parameter sukses
    header("Location: profil.php?pesan=sukses");
    exit;
} else {
    header("Location: profil.php");
    exit;
}
?>