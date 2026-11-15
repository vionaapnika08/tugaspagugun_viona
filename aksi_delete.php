Ini kodingannya yang udah ditempelin penjelasan asal-usul datanya langsung di dalam komentar pake bahasa santai:

```php
<?php
/** @var mysqli $koneksi */

// 1.PANGGIL FILE KONEKSI
// Manggil file 'koneksi.php' biar file ini terhubung ke database MySQL
require_once "koneksi.php";

// 2. AMBIL ID DARI URL
// $_GET['id'] ini DAHAPUS/DAPAT dari link URL tombol Delete di file 'tabel.php' (contoh: aksi_delete.php?id=5)
if (isset($_GET['id'])) { //operator ternari
    // intval() dipake buat mastiin nilai ID murni berupa angka
    $id = intval($_GET['id']);

    // 3. AMBIL ROLE DARI TABEL 'users'
    // Perintah SQL ini ngambil data dari kolom 'role' yang ada di tabel 'users' berdasarkan ID-nya
    $query_user = mysqli_query($koneksi, "SELECT role FROM users WHERE id = $id");
    
    // mysqli_fetch_assoc() ngambil hasil query di atas jadi array
    $data = mysqli_fetch_assoc($query_user);

    // Kalau datanya ketemu di tabel 'users':
    if ($data) {
        // $data['role'] didapat dari kolom 'role' di tabel 'users'
        // strtolower() dipake biar hurufnya kecil semua (misal 'Siswa' jadi 'siswa')
        $role = strtolower($data['role']);

        // 4. ATUR PERINTAH HAPUS SESUAI ROLE DAN TABEL RELASINYA
        
        // Kalau rolenya 'siswa':
        // Hapus data dari tabel 'users' DAN tabel 'siswa'
        // 'siswa.user_id' itu kolom penghubung (foreign key) di tabel 'siswa' yang nyambung ke 'users.id'
        if ($role === 'siswa') {
            $sql = "DELETE users, siswa FROM users 
                    LEFT JOIN siswa ON siswa.user_id = users.id 
                    WHERE users.id = $id";

        // Kalau rolenya 'guru':
        // Hapus data dari tabel 'users' DAN tabel 'guru'
        // 'guru.user_id' itu kolom penghubung (foreign key) di tabel 'guru' yang nyambung ke 'users.id'
        } elseif ($role === 'guru') {
            $sql = "DELETE users, guru FROM users 
                    LEFT JOIN guru ON guru.user_id = users.id 
                    WHERE users.id = $id";

        // Kalau rolenya selain siswa/guru (misal admin):
        // Cukup hapus datanya dari tabel 'users' aja
        } else {
            $sql = "DELETE FROM users WHERE id = $id";
        }

        // 5. JALANIN PROSES HAPUS DAN BALIKIN KE PAGE 'tabel.php'
        if (mysqli_query($koneksi, $sql)) {
            // Kalau berhasil, munculin pop-up terus balik ke file 'tabel.php'
            echo "<script>
                    alert('User berhasil dihapus'); 
                    window.location.href = 'tabel.php';
                  </script>";
            exit();
        } else {
            // Kalau gagal, munculin pop-up error terus balik ke file 'tabel.php'
            echo "<script>
                    alert('Gagal menghapus data user'); 
                    window.location.href = 'tabel.php';
                  </script>";
            exit();
        }

    // Kalau ID-nya gak ditemukan di tabel 'users':
    } else {
        echo "<script>
                alert('Data user tidak ditemukan'); 
                window.location.href = 'tabel.php';
              </script>";
        exit();
    }

// Kalau ada yang coba buka file ini langsung tanpa lewat link hapus (tanpa bawa ID di URL):
} else {
    // Memindahkan layar secara otomatis ke file 'tabel.php'
    header("Location: tabel.php");
    exit();
}
?>

```