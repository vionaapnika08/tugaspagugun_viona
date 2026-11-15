<?php
/** @var mysqli $koneksi */
// Ngambil koneksi ke database
include 'koneksi.php';

// --- 1. AMBIL DATA DARI FORM ($_POST) ---
// Dapet dari atribut <input type="hidden" name="id_mengajar"> di form
$id_mengajar = $_POST['id_mengajar']; 

// Dapet dari atribut <select name="mapel_id"> di form
$mapel_id    = $_POST['mapel_id']; 

// Dapet dari atribut <select name="kelas"> di form
$kelas       = $_POST['kelas']; 

// --- 2. PROSES UPDATE BERDASARKAN ACTION ($_GET) ---
if ($_GET['aksi'] == 'editmengajar') {
    
    // Jika dalam tabel mengajar kamu ingin memperbarui mapel_id dan juga 
    // menyesuaikan siswa_id berdasarkan kelas yang dipilih:
    // Kita ambil data siswa pertama yang ada di kelas tersebut sebagai representasi kelas
    $q_CariSiswa = mysqli_query($koneksi, "SELECT id FROM siswa WHERE kelas = '$kelas' LIMIT 1");
    
    if ($q_CariSiswa && mysqli_num_rows($q_CariSiswa) > 0) {
        $d_siswa = mysqli_fetch_assoc($q_CariSiswa);
        $siswa_id = $d_siswa['id'];

        // Query update tabel mengajar (memperbarui mapel dan siswa/kelas terkait)
        $query = "UPDATE mengajar SET mapel_id = '$mapel_id', siswa_id = '$siswa_id' WHERE id = '$id_mengajar'";
    } else {
        // Jika tidak ada siswa di kelas tersebut, minimal update mapel_id-nya saja
        $query = "UPDATE mengajar SET mapel_id = '$mapel_id' WHERE id = '$id_mengajar'";
    }

    // Eksekusi query ke database
    $hasil = mysqli_query($koneksi, $query);

} else {
    // Jika aksi tidak dikenali, set hasil false
    $hasil = false;
}

// --- 3. HASIL AKHIR & REDIRECT ---
// Ngecek apakah query berhasil dieksekusi
if ($hasil) {
    // Kalo sukses, munculin pop-up alert sukses terus pindah ke halaman index.php (atau tabel.php)
    echo "<script>alert('Data Berhasil Diubah!'); window.location='tabel_mengajar.php';</script>";
} else {
    // Kalo gagal, munculin alert gagal terus balik ke halaman sebelumnya
    echo "<script>alert('Data Gagal Diubah!'); window.history.back();</script>";
}
?>