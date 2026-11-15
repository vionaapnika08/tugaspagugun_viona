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
    <title>Tambah Data Siswa & Akun</title>
    <!-- Link CSS Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama dengan Background Foto di dalam folder 'img' */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(rgba(16, 12, 28, 0.4), rgba(10, 8, 18, 0.5)), 
                        url('img/baground_form.jpg') no-repeat center center fixed;
            background-size: cover;
            background-attachment: fixed;
            color: #f1f1f1;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR: Efek Transparan Blur */
        .navbar {
            position: relative;
            z-index: 1050;
            background-color: rgba(89, 101, 41, 0.75) !important;
            backdrop-filter: blur(12px);
            box-shadow: 0 4px 12px rgba(55, 100, 75, 0.3);
        }
        .navbar .nav-link, .navbar .navbar-brand {
            color: #f1f1f1 !important;
        }

        /* Judul dengan font ala Prasasti Yunani */
        h4 {
            font-family: 'Cinzel', serif;
            color: #fce8b2;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.6);
        }
        .text-muted {
            color: #b0b0b5 !important;
        }

        /* CARD FORM SANGAT TRANSPARAN & BORDER EMAS KACA */
        .onyx-card-container {
            background: rgba(24, 18, 43, 0.3) !important; /* Transparan agar foto di belakangnya kelihatan */
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(212, 175, 55, 0.45) !important; /* Border emas tipis transparan */
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
            border-radius: 1rem;
            padding: 2.5rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
            color: #f1f1f1;
        }

        /* Input Form Transparan */
        .form-control, .form-select {
            border: 1px solid rgba(212, 175, 55, 0.4);
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(16, 12, 28, 0.35) !important;
            color: #fff !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #d4af37;
            background-color: rgba(16, 12, 28, 0.65) !important;
            color: #fff;
            box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25);
        }
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6) !important;
        }
        .form-label {
            color: #fce8b2;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.9);
        }

        /* Tombol Aksi */
        .btn-onyx-primary {
            background: linear-gradient(135deg, rgba(73, 103, 61, 0.85), rgba(116, 152, 69, 0.85));
            border: 1px solid #d4af37;
            color: #fce8b2;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-onyx-primary:hover {
            background: linear-gradient(135deg, #6d4a9e, #5b3e8a);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-onyx-secondary {
            background-color: rgba(38, 28, 54, 0.6);
            border: 1px solid rgba(212, 175, 55, 0.6);
            color: #fce8b2;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-onyx-secondary:hover {
            background-color: rgba(53, 38, 76, 0.8);
            color: #fff;
            transform: translateY(-1px);
        }

        .onyx-hr {
            border-color: #d4af37 !important;
            opacity: 0.4;
        }
    </style>
</head>
<body>

    <!-- Panggil Navbar -->
    <?php require_once "navbar.php"; ?>

    <!-- Container Awal Form -->
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">

                <div class="card onyx-card-container border-0">
                    <div class="card-body p-0">

                        <form action="aksi_tambah_user.php" method="POST">

                            <h4 class="fw-bold mb-3 text-center">🏛️ Data Profil Siswa</h4>
                            <div class="mb-3">
                                <label class="form-label small">NIS</label>
                                <input type="text" class="form-control" name="nis" placeholder="Nomor Induk Siswa | Contoh: 12345678" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Nama Siswa</label>
                                <input type="text" class="form-control" name="nama_siswa" placeholder="Nama Lengkap Siswa | Contoh: Ujang A" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Kelas</label>
                                <input type="text" class="form-control" name="kelas" placeholder="Kelas Siswa | Contoh: XI-RPL-1" required>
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

                            <hr class="onyx-hr my-4">

                            <h4 class="fw-bold mb-3 text-center">Data Kredensial Akun</h4>

                            <div class="mb-3">
                                <label class="form-label small">Username</label>
                                <input type="text" class="form-control" name="username" placeholder="Username Akun | Contoh: ujang123" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="Password Akun | Contoh: password123" required>
                                <input type="hidden" name="role" value="siswa">
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="tabel.php" class="btn btn-onyx-secondary btn-sm px-4 py-2">Kembali</a>
                                <button type="submit" name="tambah2" class="btn btn-onyx-primary btn-sm px-4 py-2">Simpan Data</button>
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