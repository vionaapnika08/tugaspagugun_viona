<?php
session_start();
require_once('koneksi.php');

if (isset($_POST['simpan'])) {
    $siswa_id           = mysqli_real_escape_string($koneksi, $_POST['siswa_id']);
    $mapel_id           = mysqli_real_escape_string($koneksi, $_POST['mapel_id']);
    $nilai_kkm          = mysqli_real_escape_string($koneksi, $_POST['nilai_kkm']);
    $nilai_pengetahuan  = mysqli_real_escape_string($koneksi, $_POST['nilai_pengetahuan']);
    $nilai_keterampilan = mysqli_real_escape_string($koneksi, $_POST['nilai_keterampilan']);
    $keterangan         = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $query = "INSERT INTO nilai_rapor (siswa_id, mapel_id, nilai_kkm, nilai_pengetahuan, nilai_keterampilan, keterangan) 
              VALUES ('$siswa_id', '$mapel_id', '$nilai_kkm', '$nilai_pengetahuan', '$nilai_keterampilan', '$keterangan')";
    
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        // Ambil data kelas dan nama mapel berdasarkan ID yang baru saja disimpan
        $q_siswa = mysqli_query($koneksi, "SELECT kelas FROM siswa WHERE id = '$siswa_id'");
        $d_siswa = mysqli_fetch_assoc($q_siswa);
        $kelas   = $d_siswa['kelas'] ?? '';

        $q_mapel = mysqli_query($koneksi, "SELECT nama_mapel FROM mapel WHERE id = '$mapel_id'");
        $d_mapel = mysqli_fetch_assoc($q_mapel);
        $mapel   = $d_mapel['nama_mapel'] ?? '';

        // Redirect kembali ke nilai_siswa.php dengan membawa parameter kelas & mapel yang akurat
        header("Location: nilai_siswa_guru rpl 1.php?kelas=" . urlencode($kelas) . "&mapel=" . urlencode($mapel) . "&status=sukses_tambah");
        exit;
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>