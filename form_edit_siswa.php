<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/** @var mysqli $koneksi */
require_once "koneksi.php"; 

// Menangkap ID siswa dari URL yang dikirim oleh tabel (contoh: form_edit_siswa.php?id=1)
$id_siswa = isset($_GET['id']) ? $_GET['id'] : '';
$siswa = null;

// Mengambil data siswa dan data akun users yang berelasi dari database
if (!empty($id_siswa)) {
    $query = mysqli_query($koneksi, "SELECT siswa.*, users.id AS id_user, users.username FROM siswa JOIN users ON siswa.user_id = users.id WHERE siswa.id = '$id_siswa'");
    $siswa = mysqli_fetch_assoc($query);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Data Siswa & Akun</title>
    <!-- Link CSS Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(rgba(17, 17, 19, 0.45), rgba(28, 28, 30, 0.6)), 
                        url('img/siswa.jpg') no-repeat center center fixed;
            background-size: cover;
            background-attachment: fixed;
            color: #f2f2f7;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR: Efek Transparan Blur & Penyesuaian Teks */
        .navbar {
            position: relative;
            z-index: 1050;
            background-color: rgba(28, 28, 30, 0.8) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        .navbar .nav-link, 
        .navbar .navbar-brand {
            color: #fce8b2 !important;
            font-weight: 500;
        }
        .navbar .nav-link:hover {
            color: #ffffff !important;
        }
        .navbar .dropdown-menu {
            background-color: #1c1c1e;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }
        .navbar .dropdown-item {
            color: #f2f2f7;
        }
        .navbar .dropdown-item:hover {
            background-color: rgba(44, 44, 46, 0.8);
            color: #fce8b2;
        }

        h4 {
            font-family: 'Cinzel', serif;
            color: #fce8b2;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }
        .text-muted {
            color: #aeaeb2 !important;
        }
        .onyx-card-container {
            background: rgba(255, 255, 255, 0.22); /* Transparan agar foto latar belakang kelihatan */
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(212, 175, 55, 0.45);
            box-shadow: 0 15px 35px 0 rgba(0, 0, 0, 0.6);
            border-radius: 1rem;
            padding: 2.5rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
            color: #f2f2f7;
        }
        .form-control, .form-select {
            border: 1px solid rgba(174, 174, 139, 0.6);
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(28, 28, 30, 0.45);
            color: #fff !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #d4af37;
            background-color: rgba(28, 28, 30, 0.75);
            color: #fff !important;
            box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25);
        }
        .form-control::placeholder {
            color: rgba(242, 242, 247, 0.6) !important;
        }
        .form-label {
            color: #fce8b2;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
        }
        .btn-onyx-primary {
            background: linear-gradient(135deg, #111113, #2c2c2e);
            border: 1px solid #d4af37;
            color: #fce8b2;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-onyx-primary:hover {
            background: linear-gradient(135deg, #2c2c2e, #111113);
            color: #fff;
            transform: translateY(-1px);
        }
        .btn-onyx-secondary {
            background-color: rgba(254, 249, 231, 0.85);
            border: 1px solid #d4af37;
            color: #7d6608;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-onyx-secondary:hover {
            background-color: #fcf3cf;
            color: #513e02;
            transform: translateY(-1px);
        }
        .onyx-hr {
            border-color: #d4af37 !important;
            opacity: 0.4;
        }
    </style>
</head>
<body class="bg-light">

    <!-- Panggil Navbar -->
    <?php require_once "navbar.php"; ?>

    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">

                <div class="card onyx-card-container border-0">
                    <div class="card-body p-0">

                        <!-- Form Action mengarah ke file aksi edit siswa -->
                        <form action="aksi_edit_siswa.php" method="POST">

                            <!-- ID User tersembunyi untuk keperluan update tabel users -->
                            <input type="hidden" name="id_user" value="<?= $siswa['id_user'] ?? ''; ?>">

                            <h4 class="fw-bold mb-3 text-center">🏛️ Edit Data Profil Siswa</h4>
                            
                            <div class="mb-3">
                                <label class="form-label small">NIS</label>
                                <input type="text" class="form-control" name="nis" placeholder="Nomor Induk Siswa" value="<?= htmlspecialchars($siswa['nis'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small">Nama Siswa</label>
                                <input type="text" class="form-control" name="nama_siswa" placeholder="Nama Lengkap Siswa" value="<?= htmlspecialchars($siswa['nama_siswa'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small">Kelas</label>
                                <input type="text" class="form-control" name="kelas" placeholder="Kelas Siswa" value="<?= htmlspecialchars($siswa['kelas'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small">Jenis Kelamin:</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="L" <?= (isset($siswa['jenis_kelamin']) && $siswa['jenis_kelamin'] == 'L') ? 'checked' : ''; ?>>
                                    <label class="form-check-label text-light" for="laki">Laki-laki</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="P" <?= (isset($siswa['jenis_kelamin']) && $siswa['jenis_kelamin'] == 'P') ? 'checked' : ''; ?>>
                                    <label class="form-check-label text-light" for="perempuan">Perempuan</label>
                                </div>
                            </div>

                            <hr class="onyx-hr my-4">

                            <h4 class="fw-bold mb-3 text-center">Data Kredensial Akun</h4>

                            <div class="mb-3">
                                <label class="form-label small">Username</label>
                                <input type="text" class="form-control" name="username" placeholder="Username Akun" value="<?= htmlspecialchars($siswa['username'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="tabel.php" class="btn btn-onyx-secondary btn-sm px-4 py-2">Kembali</a>
                                <button type="submit" class="btn btn-onyx-primary btn-sm px-4 py-2">Update Data</button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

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