<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/** @var mysqli $koneksi */
require_once "koneksi.php"; 

// Menangkap ID guru dari URL (misal: form_edit_guru.php?id=1)
$id_guru = isset($_GET['id']) ? $_GET['id'] : '';
$guru = null;

// Mengambil data guru beserta data akun dari tabel users
if (!empty($id_guru)) {
    $query = mysqli_query($koneksi, "SELECT guru.*, users.id AS id_user, users.username FROM guru JOIN users ON guru.user_id = users.id WHERE guru.id = '$id_guru'");
    $guru = mysqli_fetch_assoc($query);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Data Guru & Akun</title>
    <!-- Link CSS Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama: Warna Asli Hijau Sage + Foto Latar Belakang */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(rgba(51, 56, 44, 0.65), rgba(36, 51, 41, 0.75)), 
                        url('img/hijaw.jpg') no-repeat center center fixed;
            background-size: cover;
            background-attachment: fixed;
            color: #f7eedb;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR & WARNA PUTIH KEEMASAN */
        .navbar {
            position: relative;
            z-index: 1050;
            background-color: rgba(31, 140, 35, 0.85) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(11, 99, 30, 0.61);
        }

        /* Mengubah teks navbar, brand, dan dropdown toggle menjadi putih keemasan */
        .navbar .nav-link, 
        .navbar .navbar-brand,
        .navbar .dropdown-toggle {
            color: #fef3c7 !important;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        /* Warna saat teks navbar di-hover (disorot kursor) */
        .navbar .nav-link:hover,
        .navbar .navbar-brand:hover {
            color: #ffffff !important;
        }

        /* Styling Dropdown Menu pada Navbar */
        .navbar .dropdown-menu {
            background-color: #243329;
            border: 1px solid rgba(212, 175, 55, 0.4);
        }

        .navbar .dropdown-item {
            color: #f7eedb;
        }

        .navbar .dropdown-item:hover {
            background-color: rgba(197, 160, 89, 0.3);
            color: #fef3c7;
        }

        /* Judul dengan font ala Prasasti Yunani */
        h4 {
            font-family: 'Cinzel', serif;
            color: #f7eedb;
            text-shadow: 0 2px 4px rgba(251, 251, 251, 0.5);
        }
        .text-muted {
            color: #d1dcd4 !important;
        }

        /* Card Kontainer Transparan dengan Nuansa Sage & Emas Asli */
        .sage-card-container {
            background: rgba(255, 255, 255, 0.22); /* Transparan agar foto latar belakang kelihatan */
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(212, 175, 55, 0.5); /* Garis emas asli */
            box-shadow: 0 10px 30px 0 rgba(0, 0, 0, 0.4);
            border-radius: 1rem;
            padding: 2.5rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
            color: #f7eedb;
        }

        /* Form Controls Transparan */
        .form-control, .form-select {
            border: 1px solid rgba(212, 175, 55, 0.45);
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(36, 51, 41, 0.45);
            color: #fff;
        }
        .form-control:focus, .form-select:focus {
            border-color: #c5a059;
            background-color: rgba(36, 51, 41, 0.7);
            color: #fff;
            box-shadow: 0 0 0 0.25rem rgba(197, 160, 89, 0.25);
        }
        .form-control::placeholder {
            color: rgba(247, 238, 219, 0.6);
        }
        .form-label {
            color: #f7eedb;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
        }

        /* Tombol Aksi Khas Istana Sage Asli */
        .btn-sage-primary {
            background: linear-gradient(135deg, #3b5344, #4f6e5c);
            border: 1px solid #c5a059;
            color: #f7eedb;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-sage-primary:hover {
            background: linear-gradient(135deg, #4f6e5c, #3b5344);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-sage-secondary {
            background-color: rgba(252, 249, 238, 0.85);
            border: 1px solid #c5a059;
            color: #735312;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-sage-secondary:hover {
            background-color: #f7eddc;
            color: #523b0c;
            transform: translateY(-1px);
        }

        .sage-hr {
            border-color: #c5a059 !important;
            opacity: 0.5;
        }
    </style>
</head>
<body>

    <!-- Panggil Navbar (Aman dan terpusat) -->
    <?php 
    if (file_exists('navbar.php')) {
        require_once "navbar.php"; 
    }
    ?>

    <!-- Container Awal Form -->
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">

                <div class="card sage-card-container border-0">
                    <div class="card-body p-0">

                        <!-- Form Action mengarah ke file proses aksi edit guru -->
                        <form action="aksi_edit_guru.php?aksi=editguru" method="POST">

                            <!-- ID User tersembunyi untuk proses update di tabel users -->
                            <input type="hidden" name="id_user" value="<?= $guru['id_user'] ?? ''; ?>">

                            <h4 class="fw-bold mb-3 text-center">🏛️ Edit Data Profil Guru</h4>
                            
                            <div class="mb-3">
                                <label class="form-label small">NIP</label>
                                <input type="text" class="form-control" name="nip" placeholder="Nomor Induk Guru" value="<?= htmlspecialchars($guru['nip'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap Guru" value="<?= htmlspecialchars($guru['nama'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small">Jenis Kelamin:</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="L" <?= (isset($guru['jenis_kelamin']) && $guru['jenis_kelamin'] == 'L') ? 'checked' : ''; ?>>
                                    <label class="form-check-label text-light" for="laki">
                                        Laki-laki
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="P" <?= (isset($guru['jenis_kelamin']) && $guru['jenis_kelamin'] == 'P') ? 'checked' : ''; ?>>
                                    <label class="form-check-label text-light" for="perempuan">
                                        Perempuan
                                    </label>
                                </div>
                            </div>

                            <hr class="sage-hr my-4">

                            <h4 class="fw-bold mb-3 text-center">Data Kredensial Akun</h4>

                            <div class="mb-3">
                                <label class="form-label small">Username</label>
                                <input type="text" class="form-control" name="username" placeholder="Username Akun" value="<?= htmlspecialchars($guru['username'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                                <input type="hidden" name="role" value="guru">
                            </div>

                            <!-- Tombol Aksi Bawah yang Sudah Disederhanakan -->
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="daftar_guru2.php" class="btn btn-sage-secondary btn-sm px-4 py-2">Kembali</a>
                                <button type="submit" class="btn btn-sage-primary btn-sm px-4 py-2">Update Data</button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Panggil Footer Terpusat -->
    <?php 
    if (file_exists('footer.php')) {
        require_once "footer.php"; 
    } else {
        echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>';
        echo '</body></html>';
    }
    ?>
</body>
</html>