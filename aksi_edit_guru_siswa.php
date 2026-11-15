<?php
/** @var mysqli $koneksi */
require_once 'koneksi.php';

$aksi = $_GET['aksi'] ?? '';

// ==========================================
// PROSES EDIT SISWA
// ==========================================
if ($aksi == 'editsiswa') {
    $id_user       = $_POST['id_user'] ?? '';
    $username      = $_POST['username'] ?? '';
    $password      = $_POST['password'] ?? '';
    $nis           = $_POST['nis'] ?? '';
    $nama          = $_POST['nama'] ?? '';
    $kelas         = $_POST['kelas'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';

    // Update users
    if (!empty($password)) {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmtUser = mysqli_prepare($koneksi, "UPDATE users SET username = ?, password = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmtUser, "ssi", $username, $password_hashed, $id_user);
    } else {
        $stmtUser = mysqli_prepare($koneksi, "UPDATE users SET username = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmtUser, "si", $username, $id_user);
    }
    mysqli_stmt_execute($stmtUser);
    mysqli_stmt_close($stmtUser);

    // Update siswa
    $stmtSiswa = mysqli_prepare($koneksi, "UPDATE siswa SET nis = ?, nama_siswa = ?, kelas = ?, jenis_kelamin = ? WHERE user_id = ?");
    mysqli_stmt_bind_param($stmtSiswa, "ssssi", $nis, $nama, $kelas, $jenis_kelamin, $id_user);
    mysqli_stmt_execute($stmtSiswa);
    mysqli_stmt_close($stmtSiswa);

    // [UBAH DI SINI] Redirect khusus ke tabel siswa
    header("Location: daftar_siswa2.php?pesan=sukses_edit");
    exit;

// ==========================================
// PROSES EDIT GURU
// ==========================================
} elseif ($aksi == 'editguru') {
    $id_user       = $_POST['id_user'] ?? '';
    $username      = $_POST['username'] ?? '';
    $password      = $_POST['password'] ?? '';
    $nip           = $_POST['nip'] ?? '';
    $nama          = $_POST['nama'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';

    // Update users
    if (!empty($password)) {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmtUser = mysqli_prepare($koneksi, "UPDATE users SET username = ?, password = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmtUser, "ssi", $username, $password_hashed, $id_user);
    } else {
        $stmtUser = mysqli_prepare($koneksi, "UPDATE users SET username = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmtUser, "si", $username, $id_user);
    }
    mysqli_stmt_execute($stmtUser);
    mysqli_stmt_close($stmtUser);

    // Update guru
    $stmtGuru = mysqli_prepare($koneksi, "UPDATE guru SET nip = ?, nama = ?, jenis_kelamin = ? WHERE user_id = ?");
    mysqli_stmt_bind_param($stmtGuru, "sssi", $nip, $nama, $jenis_kelamin, $id_user);
    mysqli_stmt_execute($stmtGuru);
    mysqli_stmt_close($stmtGuru);

    // [UBAH DI SINI] Redirect khusus ke tabel guru
    header("Location: daftar_guru2.php?pesan=sukses_edit");
    exit;

} else {
    header("Location: daftar_guru2.php?pesan=gagal");
    exit;
}