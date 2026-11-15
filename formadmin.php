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
    <title>Tambah Data Admin</title>
    <!-- Link CSS Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama Tema Biru Laut (Ocean Blue Theme) + Background Foto */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(rgba(12, 35, 64, 0.45), rgba(7, 22, 41, 0.6)), 
                        url('img/f1.jpg') no-repeat center center fixed;
            background-size: cover;
            background-attachment: fixed;
            color: #e0f2fe;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR: Efek Transparan Blur & Penyesuaian Warna Teks */
        .navbar {
            position: relative;
            z-index: 1050;
            background-color: rgba(12, 35, 64, 0.8) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        .navbar .nav-link, 
        .navbar .navbar-brand {
            color: #bae6fd !important;
            font-weight: 500;
        }
        .navbar .nav-link:hover {
            color: #ffffff !important;
        }
        .navbar .dropdown-menu {
            background-color: #0c2340;
            border: 1px solid rgba(56, 189, 248, 0.3);
        }
        .navbar .dropdown-item {
            color: #e0f2fe;
        }
        .navbar .dropdown-item:hover {
            background-color: rgba(3, 105, 161, 0.5);
            color: #bae6fd;
        }

        /* Judul dengan font ala Prasasti Yunani */
        h4 {
            font-family: 'Cinzel', serif;
            color: #bae6fd;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }
        .text-muted {
            color: #7dd3fc !important;
        }

        /* Card Kontainer dengan Efek Kaca Transparan & Nuansa Biru Laut */
        .ocean-card-container {
            background: rgba(12, 35, 64, 0.3); /* Transparan agar foto latar belakang kelihatan */
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(56, 189, 248, 0.45); /* Sentuhan garis biru laut terang/cyan */
            box-shadow: 0 15px 35px 0 rgba(0, 0, 0, 0.6);
            border-radius: 1rem;
            padding: 2.5rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
            color: #e0f2fe;
        }

        /* Form Controls Transparan */
        .form-control, .form-select {
            border: 1px solid rgba(56, 189, 248, 0.4);
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(7, 22, 41, 0.4);
            color: #fff !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #38bdf8;
            background-color: rgba(7, 22, 41, 0.7);
            color: #fff !important;
            box-shadow: 0 0 0 0.25rem rgba(56, 189, 248, 0.25);
        }
        .form-control::placeholder {
            color: rgba(224, 242, 254, 0.6) !important;
        }
        .form-label {
            color: #bae6fd;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
        }

        /* Tombol Aksi Khas Tema Biru Laut */
        .btn-ocean-primary {
            background: linear-gradient(135deg, #0284c7, #0369a1);
            border: 1px solid #38bdf8;
            color: #f0f9ff;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-ocean-primary:hover {
            background: linear-gradient(135deg, #0369a1, #075985);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-ocean-secondary {
            background-color: rgba(14, 116, 144, 0.4);
            border: 1px solid rgba(56, 189, 248, 0.5);
            color: #bae6fd;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-ocean-secondary:hover {
            background-color: rgba(14, 116, 144, 0.7);
            color: #fff;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

<?php require_once "navbar.php"; ?>

<!-- Container Awal -->
<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card ocean-card-container border-0">
                <div class="card-body p-0">

                    <form action="aksi_tambah_user.php" method="POST">

                        <h4 class="fw-bold mb-4 text-center">🏛️ Tambah Data Admin</h4>

                        <div class="mb-3">
                            <label class="form-label small">Username</label>
                            <input type="text" class="form-control" name="username" placeholder="Username Akun | Contoh: admin123" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Password Akun | Contoh: password123" required>
                            <input type="hidden" name="role" value="admin">
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="tabel.php" class="btn btn-ocean-secondary btn-sm px-4 py-2">Kembali</a>
                            <button type="submit" name="tambah2" class="btn btn-ocean-primary btn-sm px-4 py-2">Simpan Data</button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<?php 
// Panggil Footer Terpusat (Tanpa duplikat tag HTML/body)
if (file_exists('footer.php')) {
    require_once "footer.php"; 
} else {
    echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>';
    echo '</body></html>';
}
?>
</body>
</html>