<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Panggil file koneksi database Anda
include 'koneksi.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $role     = $_SESSION['role'] ?? 'siswa';
    $username = $_SESSION['username'] ?? '';

    // --- 1. PROSES UPDATE ROLE GURU ---
    if ($role === 'guru') {
        $nip_baru      = trim($_POST['nip'] ?? '');
        $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
        $nip_lama      = $_SESSION['nip'] ?? ''; 

        $stmt = $koneksi->prepare("UPDATE guru SET nip = ?, jenis_kelamin = ? WHERE nip = ? OR username = ?");
        $stmt->bind_param("ssss", $nip_baru, $jenis_kelamin, $nip_lama, $username);
        $stmt->execute();
        
        // Perbarui session NIP
        $_SESSION['nip'] = $nip_baru;

    // --- 2. PROSES UPDATE ROLE SISWA ---
    } elseif ($role === 'siswa') {
        $nisn_baru     = trim($_POST['nisn'] ?? '');
        $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
        $nisn_lama     = $_SESSION['nisn'] ?? '';

        $stmt = $koneksi->prepare("UPDATE siswa SET nisn = ?, jenis_kelamin = ? WHERE nisn = ? OR username = ?");
        $stmt->bind_param("ssss", $nisn_baru, $jenis_kelamin, $nisn_lama, $username);
        $stmt->execute();
        
        // Perbarui session NISN
        $_SESSION['nisn'] = $nisn_baru;

    // --- 3. PROSES UPDATE ROLE ADMIN ---
    } elseif ($role === 'admin') {
        // Admin di sini tidak mengubah NIP/NISN, jadi bagian profilnya aman.
        // Jika admin ingin mengubah nama lengkap di tabel users, bisa ditambahkan di sini jika ada kolomnya.
    }

    // --- 4. PROSES GANTI PASSWORD (BERLAKU UNTUK SEMUA ROLE) ---
    if (!empty($_POST['password_baru'])) {
        $password_baru   = $_POST['password_baru'];
        $password_simpan = password_hash($password_baru, PASSWORD_DEFAULT);
        
        $stmt_pass = $koneksi->prepare("UPDATE users SET password = ? WHERE username = ?");
        $stmt_pass->bind_param("ss", $password_simpan, $username);
        $stmt_pass->execute();
    }

    // Redirect kembali ke halaman form edit dengan pesan sukses
    header("Location: profil.php?pesan=sukses");
    exit;

} else {
    // Jika file diakses langsung tanpa melalui tombol submit POST
    header("Location: profil.php");
    exit;
}
?>