<?php
/** @var mysqli $koneksi */
// Ngambil koneksi ke database
include 'koneksi.php';

// --- 1. AMBIL DATA DARI FORM ($_POST) ---
// Dapet dari atribut <input type="hidden" name="id_user"> di form
$id       = $_POST['id_user']; 

// Dapet dari atribut <input type="text" name="username"> di form
$username = $_POST['username']; 

// Dapet dari atribut <input type="password" name="password"> di form
$pass     = $_POST['password']; 

// Dapet dari atribut <input type="hidden" name="role"> di form
$role     = $_POST['role']; 

// --- 2. UPDATE TABEL USERS (LOGIN) ---
// Ngecek apakah inputan password diisi sama user
if ($pass != "") {
    // Kalo diisi, acak/enkripsi password dulu pake password_hash
    $pass_hash = password_hash($pass, PASSWORD_DEFAULT);
    
    // Bikin query update username & password baru berdasarkan ID user
    $query = "UPDATE users SET username='$username', password='$pass_hash' WHERE id='$id'";
} else {
    // Kalo password dikosongin, cuma update usernamenya aja (password gak diubah)
    $query = "UPDATE users SET username='$username' WHERE id='$id'";
}

// Eksekusi query update ke tabel 'users'
$hasil = mysqli_query($koneksi, $query);

// --- 3. UPDATE TABEL DETAIL SESUAI ACTION ($_GET) ---
// $_GET['aksi'] dapet dari URL di action form, contoh: action="aksi_edit.php?aksi=editsiswa"

if ($_GET['aksi'] == 'editsiswa') {
    // Ambil data khusus siswa dari form
    $nama  = $_POST['nama'];          // Dapet dari <input name="nama">
    $jk    = $_POST['jenis_kelamin']; // Dapet dari <select name="jenis_kelamin">
    $nis   = $_POST['nis'];           // Dapet dari <input name="nis">
    $kelas = $_POST['kelas'];         // Dapet dari <input name="kelas">

    // Query buat update data di tabel 'siswa' berdasarkan user_id
    $query2 = "UPDATE siswa SET nama_siswa='$nama', jenis_kelamin='$jk', nis='$nis', kelas='$kelas' WHERE user_id='$id'";
    
    // Eksekusi query tabel siswa
    $result = mysqli_query($koneksi, $query2);

} elseif ($_GET['aksi'] == 'editguru') {
    // Ambil data khusus guru dari form
    $nama = $_POST['nama'];          // Dapet dari <input name="nama">
    $jk   = $_POST['jenis_kelamin']; // Dapet dari <select name="jenis_kelamin">
    $nip  = $_POST['nip'];           // Dapet dari <input name="nip">

    // Query buat update data di tabel 'guru' berdasarkan user_id
    $query2 = "UPDATE guru SET nama='$nama', jenis_kelamin='$jk', nip='$nip' WHERE user_id='$id'";
    
    // Eksekusi query tabel guru
    $result = mysqli_query($koneksi, $query2);

} elseif ($_GET['aksi'] == 'editadmin') {
    // Karena admin gak punya tabel detail tambahan, langsung diset true biar dianggap sukses
    $result = true; 
}

// --- 4. HASIL AKHIR & REDIRECT ---
// Ngecek apakah query tabel 'users' ($hasil) DAN query tabel detail ($result) dua-duanya berhasil
if ($hasil && $result) {
    // Kalo sukses, munculin pop-up alert sukses terus pindah ke halaman tabel.php
    echo "<script>alert('Data Berhasil Diubah!'); window.location='tabel.php';</script>";
} else {
    // Kalo ada yang gagal, munculin alert gagal terus balik ke tabel.php
    echo "<script>alert('Data Gagal Diubah!'); window.location='tabel.php';</script>";
}
?>