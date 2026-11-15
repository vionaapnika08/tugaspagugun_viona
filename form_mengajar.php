<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
/** @var mysqli $koneksi */
require_once('koneksi.php');

// Ambil daftar kelas secara unik (hanya kelasnya saja, tidak double per siswa)
$query_siswa = "SELECT MIN(id) AS id, kelas FROM siswa GROUP BY kelas ORDER BY kelas ASC";
$result_siswa = mysqli_query($koneksi, $query_siswa);

// Ambil data guru
$query_guru = "SELECT id, nama FROM guru ORDER BY nama ASC";
$result_guru = mysqli_query($koneksi, $query_guru);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Tambah Mengajar</title>
    <!-- Link CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama Tema Kerajaan Yunani (Nuansa Emerald & Emas) + Background Foto */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(rgba(20, 56, 38, 0.45), rgba(10, 30, 20, 0.6)), 
                        url('img/sageh.jpg') no-repeat center center fixed;
            background-size: cover;
            background-attachment: fixed;
            color: #f3e9d2;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR: Efek Transparan Blur & Penyesuaian Teks */
        .navbar {
            position: relative;
            z-index: 1050;
            background-color: rgba(20, 56, 38, 0.8) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        .navbar .nav-link, 
        .navbar .navbar-brand {
            color: #f3e9d2 !important;
            font-weight: 500;
        }
        .navbar .nav-link:hover {
            color: #ffffff !important;
        }
        .navbar .dropdown-menu {
            background-color: #143826;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }
        .navbar .dropdown-item {
            color: #f3e9d2;
        }
        .navbar .dropdown-item:hover {
            background-color: rgba(32, 96, 61, 0.6);
            color: #ffffff;
        }

        /* Judul dengan font ala Prasasti Yunani */
        h5 {
            font-family: 'Cinzel', serif;
            color: #f3e9d2;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }
        .text-muted {
            color: #a4c4b5 !important;
        }

        /* Kontainer Efek Marmer & Kaca (Royal Emerald Transparan) */
        .royal-container {
            background: rgba(255, 255, 255, 0.22); /* Transparan agar foto latar belakang kelihatan */
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(212, 175, 55, 0.45); /* Garis emas */
            box-shadow: 0 15px 35px 0 rgba(0, 0, 0, 0.6);
            border-radius: 1.25rem;
            padding: 2.5rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
            color: #f3e9d2;
        }

        /* Form Controls Transparan */
        .form-control, .form-select {
            border: 1px solid rgba(164, 196, 181, 0.5);
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(20, 56, 38, 0.45);
            color: #fff !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #d4af37;
            background-color: rgba(20, 56, 38, 0.75);
            color: #fff !important;
            box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25);
        }
        .form-control::placeholder {
            color: rgba(243, 233, 210, 0.6) !important;
        }
        .form-label {
            color: #f3e9d2;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
        }

        /* Tombol Aksi Khas Istana Emerald */
        .btn-emerald-primary {
            background: linear-gradient(135deg, #143826, #20603d);
            border: 1px solid #d4af37;
            color: #f3e9d2;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-emerald-primary:hover {
            background: linear-gradient(135deg, #1b4d34, #287a4f);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-emerald-secondary {
            background-color: rgba(254, 249, 231, 0.85);
            border: 1px solid #d4af37;
            color: #7d6608;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-emerald-secondary:hover {
            background-color: #fcf3cf;
            color: #513e02;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

    <!-- Panggil Navbar -->
    <?php require_once('navbar.php'); ?>

    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
              
              <!-- Card Pembungkus dengan Efek Royal Emerald -->
              <div class="card royal-container border-0">
                <div class="card-body p-0">
                    
                    <h5 class="card-title mb-4 fw-bold text-center">🏛️ Form Tambah Mengajar</h5>
                    
                    <form action="aksi_tambah_mengajar.php" method="POST">
                        <!-- Pilih Kelas -->
                        <div class="mb-3">
                            <label for="siswa_id" class="form-label small">Pilih Kelas</label>
                            <select name="siswa_id" id="siswa_id" class="form-select" required>
                                <option value="" selected disabled>Pilih Kelas...</option>
                                <?php while ($row_siswa = mysqli_fetch_assoc($result_siswa)): ?>
                                    <option value="<?= $row_siswa['id']; ?>" class="text-dark">
                                        <?= htmlspecialchars($row_siswa['kelas']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <!-- Pilih Guru -->
                        <div class="mb-4">
                            <label for="guru_id" class="form-label small">Pilih Guru</label>
                            <select name="guru_id" id="guru_id" class="form-select" required>
                                <option value="" selected disabled>Pilih Guru...</option>
                                <?php while ($row_guru = mysqli_fetch_assoc($result_guru)): ?>
                                    <option value="<?= $row_guru['id']; ?>" class="text-dark">
                                        <?= htmlspecialchars($row_guru['nama']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex gap-2 justify-content-end">
                            <button type="submit" name="simpan" class="btn btn-emerald-primary px-4 py-2">Simpan Data</button>
                            <a href="tabel_mengajar.php" class="btn btn-emerald-secondary px-4 py-2">Kembali</a>
                        </div>
                    </form>
                </div>
              </div>

            </div>
        </div>
    </div>

    <!-- Panggil Footer (Tanpa tag penutup duplikat di bawahnya) -->
    <?php 
    if (file_exists('footer.php')) {
        require_once('footer.php'); 
    } else {
        echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>';
        echo '</body></html>';
    }
    ?>
</body>
</html>