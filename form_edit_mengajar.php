<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
/** @var mysqli $koneksi */
require_once('koneksi.php');

// Ambil ID dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header("Location: tabel_mengajar.php");
    exit();
}

// Ambil data mengajar berdasarkan ID
$sql_edit = "SELECT * FROM mengajar WHERE id = $id";
$result_edit = mysqli_query($koneksi, $sql_edit);
$data_mengajar = mysqli_fetch_assoc($result_edit);

if (!$data_mengajar) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='tabel_mengajar.php';</script>";
    exit();
}

// Ambil daftar kelas unik dari tabel siswa
$sql_kelas = "SELECT DISTINCT kelas FROM siswa ORDER BY kelas ASC";
$result_kelas = mysqli_query($koneksi, $sql_kelas);

// Ambil daftar mata pelajaran dan guru pengampunya
$sql_mapel = "SELECT mapel.id, mapel.nama_mapel, guru.nama AS nama_guru 
              FROM mapel 
              LEFT JOIN guru ON mapel.guru_id = guru.id 
              ORDER BY mapel.nama_mapel ASC";
$result_mapel = mysqli_query($koneksi, $sql_mapel);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Data Mengajar - Tema Hijau Zamrud</title>
    <!-- Link CSS Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama Tema Hijau Zamrud (Emerald Theme) */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #061c14 0%, #0d2e22 50%, #091f17 100%);
            background-attachment: fixed;
            color: #d1e7dd;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR: Memastikan navbar berada di lapisan teratas dan aman diklik */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 9999 !important;
            background-color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        /* Judul dengan font ala Prasasti Yunani */
        h1, h2, h3, h4, h5 {
            font-family: 'Cinzel', serif;
            color: #d4af37 !important; /* Aksen Gold khas kemewahan zamrud */
        }
        .text-muted {
            color: #a3c1ad !important;
        }

        /* Card Kontainer dengan Efek Kaca Gelap & Zamrud */
        .emerald-card-container {
            background: rgba(13, 46, 34, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.3);
            box-shadow: 0 10px 30px 0 rgba(0, 0, 0, 0.4);
            border-radius: 1rem;
            padding: 2.5rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        /* Form Controls Tema Zamrud */
        .emerald-card-container .form-control, 
        .emerald-card-container .form-select {
            border: 1px solid #198754;
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(9, 31, 23, 0.8);
            color: #e2f0d9 !important;
        }
        .emerald-card-container .form-control:focus, 
        .emerald-card-container .form-select:focus {
            border-color: #d4af37;
            background-color: rgba(13, 46, 34, 0.95);
            color: #e2f0d9 !important;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
        }
        .emerald-card-container .form-control::placeholder {
            color: #a3c1ad !important;
        }

        /* Tombol Kustom Hijau Zamrud */
        .btn-emerald {
            background: linear-gradient(135deg, #198754, #146c43);
            border: 1px solid rgba(212, 175, 55, 0.4);
            color: #fff;
            font-weight: 600;
        }
        .btn-emerald:hover {
            background: linear-gradient(135deg, #157347, #0f5132);
            color: #f8f9fa;
            border-color: #d4af37;
        }
        
        .emerald-hr {
            border-color: #d4af37 !important;
            opacity: 0.3;
        }
    </style>
</head>
<body>

    <!-- Panggil Navbar Terpusat -->
    <?php 
    if (file_exists('navbar.php')) {
        require_once('navbar.php'); 
    }
    ?>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="emerald-card-container">
                    <div class="text-center mb-4">
                        <h5 class="card-title m-0 fw-bold">💎 Edit Data Mengajar</h5>
                        <p class="text-muted small mt-1">Perbarui informasi kelas dan mata pelajaran pengampu.</p>
                    </div>

                    <hr class="emerald-hr mb-4">

                    <!-- Form Edit Data Mengajar -->
                    <form action="aksi_edit_mengajar.php?aksi=editmengajar" method="POST">
                        
                        <!-- ID Mengajar yang akan di-update -->
                        <input type="hidden" name="id_mengajar" value="<?= $data_mengajar['id']; ?>">

                        <!-- Pilihan Kelas -->
                        <div class="mb-3">
                            <label for="kelas" class="form-label text-light small fw-semibold">Pilih Kelas</label>
                            <select name="kelas" id="kelas" class="form-select" required>
                                <option value="" disabled>-- Pilih Kelas --</option>
                                <?php 
                                // Ambil kelas dari data siswa yang terhubung saat ini
                                $current_siswa_id = $data_mengajar['siswa_id'] ?? 0;
                                $q_sis = mysqli_query($koneksi, "SELECT kelas FROM siswa WHERE id = $current_siswa_id");
                                $d_sis = mysqli_fetch_assoc($q_sis);
                                $kelas_sekarang = $d_sis['kelas'] ?? '';

                                while($kls = mysqli_fetch_assoc($result_kelas)) {
                                    $selected = ($kls['kelas'] == $kelas_sekarang) ? 'selected' : '';
                                    echo "<option value='{$kls['kelas']}' $selected>{$kls['kelas']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Pilihan Mata Pelajaran -->
                        <div class="mb-4">
                            <label for="mapel_id" class="form-label text-light small fw-semibold">Pilih Mata Pelajaran</label>
                            <select name="mapel_id" id="mapel_id" class="form-select" required>
                                <option value="" disabled>-- Pilih Mata Pelajaran & Guru --</option>
                                <?php while($mapel = mysqli_fetch_assoc($result_mapel)) {
                                    $selected = ($mapel['id'] == $data_mengajar['mapel_id']) ? 'selected' : '';
                                    $label_mapel = $mapel['nama_mapel'] . ' | ' . ($mapel['nama_guru'] ?? 'Tanpa Guru');
                                    echo "<option value='{$mapel['id']}' $selected>{$label_mapel}</option>";
                                } ?>
                            </select>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex gap-2 justify-content-end mt-4">
                            <a href="tabel_mengajar.php" class="btn btn-secondary px-4">Kembali</a>
                            <button type="submit" name="update" class="btn btn-emerald px-4">Simpan Perubahan</button>
                        </div>
                    </form>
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