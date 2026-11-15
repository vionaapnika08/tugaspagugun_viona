<?php
session_start();
require_once('koneksi.php');

if (isset($_POST['simpan'])) {
    $siswa_id = mysqli_real_escape_string($koneksi, $_POST['siswa_id']);
    $guru_id  = mysqli_real_escape_string($koneksi, $_POST['guru_id']);

    // Cari mapel_id berdasarkan guru_id yang dipilih (jika relasinya melalui tabel mapel)
    $q_mapel = mysqli_query($koneksi, "SELECT id FROM mapel WHERE guru_id = '$guru_id' LIMIT 1");
    $data_mapel = mysqli_fetch_assoc($q_mapel);

    if ($data_mapel) {
        $mapel_id = $data_mapel['id'];

        // PERBAIKAN: Tambahkan 'guru_id' ke dalam kolom dan nilai insert
        $sql = "INSERT INTO mengajar (guru_id, mapel_id, siswa_id) VALUES ('$guru_id', '$mapel_id', '$siswa_id')";

        if (mysqli_query($koneksi, $sql)) {
            echo "<script>
                    alert('Data mengajar berhasil ditambahkan!');
                    window.location.href = 'tabel_mengajar.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menyimpan data: " . mysqli_error($koneksi) . "');
                    window.location.href = 'form_mengajar.php';
                  </script>";
        }
    } else {
        echo "<script>
                    alert('Guru yang dipilih belum memiliki mata pelajaran terdaftar!');
                    window.location.href = 'form_mengajar.php';
                  </script>";
    }
} else {
    header("Location: tabel_mengajar.php");
    exit();
}
?>