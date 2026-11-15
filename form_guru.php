<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Data Guru & Akun </title>
    <!-- Link CSS Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama Tema Ungu Kerajaan (Royal Imperial Purple Theme) + Background Foto */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(rgba(18, 8, 28, 0.45), rgba(21, 9, 36, 0.6)), 
                        url('img/unyu.jpg') no-repeat center center fixed;
            background-size: cover;
            background-attachment: fixed;
            color: #ebdff7;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR: Efek Transparan Blur & Penyesuaian Teks */
        .navbar {
            position: relative;
            z-index: 1050;
            background-color: rgba(32, 16, 51, 0.85) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        .navbar .nav-link, 
        .navbar .navbar-brand {
            color: #fef3c7 !important;
            font-weight: 500;
        }
        .navbar .nav-link:hover {
            color: #ffffff !important;
        }
        .navbar .dropdown-menu {
            background-color: #201033;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }
        .navbar .dropdown-item {
            color: #ebdff7;
        }
        .navbar .dropdown-item:hover {
            background-color: rgba(111, 66, 193, 0.4);
            color: #fef3c7;
        }

        /* Judul dengan font ala Prasasti Yunani */
        h4 {
            font-family: 'Cinzel', serif;
            color: #fef3c7;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }
        .text-muted {
            color: #d1b8eb !important;
        }

        /* Card Kontainer dengan Efek Kaca Ungu & Emas Transparan */
        .purple-card-container {
            background: rgba(32, 16, 51, 0.35); /* Transparan agar foto latar belakang kelihatan */
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(212, 175, 55, 0.45);
            box-shadow: 0 15px 35px 0 rgba(0, 0, 0, 0.6);
            border-radius: 1rem;
            padding: 2.5rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
            color: #ebdff7;
        }

        /* Form Controls Tema Ungu Transparan */
        .form-control, .form-select {
            border: 1px solid rgba(92, 59, 128, 0.7);
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(21, 9, 36, 0.45);
            color: #fef3c7 !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #d4af37;
            background-color: rgba(32, 16, 51, 0.75);
            color: #fef3c7 !important;
            box-shadow: 0 0 0 0.25rem rgba(111, 66, 193, 0.25);
        }
        .form-control::placeholder {
            color: rgba(209, 184, 235, 0.6) !important;
        }
        .form-label {
            color: #fef3c7;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
        }

        /* Tombol Kustom Ungu Kerajaan */
        .btn-purple-primary {
            background: linear-gradient(135deg, #6f42c1, #5a32a3);
            border: 1px solid rgba(212, 175, 55, 0.4);
            color: #fef3c7;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-purple-primary:hover {
            background: linear-gradient(135deg, #5a32a3, #472685);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-purple-secondary {
            background-color: rgba(32, 16, 51, 0.6);
            border: 1px solid rgba(212, 175, 55, 0.5);
            color: #fef3c7;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-purple-secondary:hover {
            background-color: rgba(48, 24, 77, 0.8);
            color: #fff;
            transform: translateY(-1px);
        }

        .purple-hr {
            border-color: #d4af37 !important;
            opacity: 0.4;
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

                <div class="card purple-card-container border-0">
                    <div class="card-body p-0">

                        <form action="aksi_tambah_guru.php" method="POST">

                            <h4 class="fw-bold mb-3 text-center">🏛️ Data Profil Guru</h4>
                            <div class="mb-3">
                                <label class="form-label small">NIP</label>
                                <input type="text" class="form-control" name="nip" placeholder="Nomor Induk Guru | Contoh: 12345678" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap Guru | Contoh: Budi Santoso, M.Pd." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Jenis Kelamin:</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="L" checked>
                                    <label class="form-check-label text-light" for="laki">
                                        Laki-laki
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="P">
                                    <label class="form-check-label text-light" for="perempuan">
                                        Perempuan
                                    </label>
                                </div>
                            </div>

                            <hr class="purple-hr my-4">

                            <h4 class="fw-bold mb-3 text-center">Data Kredensial Akun</h4>

                            <div class="mb-3">
                                <label class="form-label small">Username</label>
                                <input type="text" class="form-control" name="username" placeholder="Username Akun | Contoh: budi123" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="Password Akun | Contoh: password123" required>
                                <input type="hidden" name="role" value="guru">
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="tabel.php" class="btn btn-purple-secondary btn-sm px-4 py-2">Kembali</a>
                                <button type="submit" name="tambah2" class="btn btn-purple-primary btn-sm px-4 py-2">Simpan Data</button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Panggil Footer Terpusat (Tanpa duplikat tag HTML/body) -->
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