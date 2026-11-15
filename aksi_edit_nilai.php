<?php
// Memulai sesi PHP untuk memastikan status login aktif
session_start();

// Memanggil file koneksi database agar PHP terhubung ke MySQL
require_once('koneksi.php');

// Memeriksa apakah tombol dengan atribut name="update" pada form telah ditekan
if (isset($_POST['update'])) {
    
    // Menangkap dan mengamankan data yang dikirim dari form edit nilai via metode POST
    $id                 = mysqli_real_escape_string($koneksi, $_POST['id']);
    $siswa_id           = mysqli_real_escape_string($koneksi, $_POST['siswa_id']);
    $mapel_id           = mysqli_real_escape_string($koneksi, $_POST['mapel_id']);
    $nilai_kkm          = mysqli_real_escape_string($koneksi, $_POST['nilai_kkm']);
    $nilai_pengetahuan  = mysqli_real_escape_string($koneksi, $_POST['nilai_pengetahuan']);
    $nilai_keterampilan = mysqli_real_escape_string($koneksi, $_POST['nilai_keterampilan']);
    $keterangan         = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    // Membuat kueri SQL untuk memperbarui (UPDATE) data di tabel nilai_rapor
    $query = "UPDATE nilai_rapor SET 
                siswa_id = '$siswa_id', 
                mapel_id = '$mapel_id', 
                nilai_kkm = '$nilai_kkm', 
                nilai_pengetahuan = '$nilai_pengetahuan', 
                nilai_keterampilan = '$nilai_keterampilan', 
                keterangan = '$keterangan' 
              WHERE id = '$id'";
    
    // Menjalankan kueri SQL ke database
    $result = mysqli_query($koneksi, $query);

    // Jika proses update berhasil
    if ($result) {
        
        // Mengambil kembali informasi kelas siswa dan nama mapel berdasarkan ID nilai 
        // yang baru saja diperbarui untuk keperluan redirect yang akurat
        $q_info = mysqli_query($koneksi, "SELECT siswa.kelas, mapel.nama_mapel 
                                         FROM nilai_rapor 
                                         JOIN siswa ON siswa.id = nilai_rapor.siswa_id 
                                         JOIN mapel ON mapel.id = nilai_rapor.mapel_id 
                                         WHERE nilai_rapor.id = '$id'");
        $d_info = mysqli_fetch_assoc($q_info);
        
        // Menyimpan data kelas dan mapel ke dalam variabel (jika kosong, bernilai string kosong)
        $kelas = $d_info['kelas'] ?? '';
        $mapel = $d_info['nama_mapel'] ?? '';

        // Mengarahkan (redirect) kembali pengguna ke halaman daftar nilai dengan membawa parameter kelas dan mapel
        header("Location: nilai_siswa_guru rpl 1.php?kelas=" . urlencode($kelas) . "&mapel=" . urlencode($mapel) . "&status=sukses_update");
        exit;
        
    } else {
        // Jika kueri gagal dijalankan, tampilkan pesan error dari database
        echo "Gagal mengupdate data: " . mysqli_error($koneksi);
    }
}
?>