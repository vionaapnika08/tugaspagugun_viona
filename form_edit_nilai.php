<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once('koneksi.php');

// 1. Identifikasi guru yang sedang login
$nama_guru_login = $_SESSION['nama_guru'] ?? $_SESSION['username'] ?? 'Bu Mutiara';

// 2. Tangkap ID nilai yang akan diedit dari URL
$id = $_GET['id'] ?? '';

// 3. Ambil data nilai, siswa, DAN mapel langsung berdasarkan ID nilai tersebut dari database
$query_nilai = "SELECT nilai_rapor.*, siswa.nama_siswa, siswa.kelas, mapel.id AS mapel_id, mapel.nama_mapel 
                FROM nilai_rapor 
                JOIN siswa ON siswa.id = nilai_rapor.siswa_id 
                JOIN mapel ON mapel.id = nilai_rapor.mapel_id 
                WHERE nilai_rapor.id = '$id'";
$result_nilai = mysqli_query($koneksi, $query_nilai);
$data = mysqli_fetch_assoc($result_nilai);

// Jika data tidak ditemukan, kembalikan ke halaman daftar nilai
if (!$data) {
    header("Location: nilai_siswa_guru rpl 1.php");
    exit;
}

$mapel_id   = $data['mapel_id'];
$nama_mapel = $data['nama_mapel'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Edit Nilai Siswa - Royal Sapphire Theme</title>
    <!-- Link CSS Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama Tema Kerajaan (Nuansa Sapphire & Emas) */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #f2f6fc 0%, #e3edf7 50%, #d1e2f3 100%);
            background-attachment: fixed;
            color: #243447;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR: Memastikan navbar aman, di atas elemen lain, dan tidak terganggu */
        .navbar {
            position: relative;
            z-index: 1050;
            background-color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* Judul dengan font ala Prasasti Yunani */
        h5 {
            font-family: 'Cinzel', serif;
            color: #102a43;
        }
        .text-secondary, .text-muted {
            color: #627d98 !important;
        }

        /* Card Kontainer dengan Efek Kaca & Marmer Sapphire */
        .sapphire-card-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.35); /* Sentuhan garis emas */
            box-shadow: 0 10px 30px 0 rgba(16, 42, 67, 0.1);
            border-radius: 1rem;
            padding: 2.5rem !important;
        }

        /* Form Controls */
        .form-control, .form-select {
            border: 1px solid #9fb3c8;
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(255, 255, 255, 0.9);
        }
        .form-control:focus, .form-select:focus {
            border-color: #102a43;
            box-shadow: 0 0 0 0.25rem rgba(16, 42, 67, 0.15);
        }
        .form-label {
            color: #102a43;
            font-weight: 600;
        }

        /* Tombol Aksi Khas Istana Sapphire */
        .btn-sapphire-primary {
            background: linear-gradient(135deg, #102a43, #243b53);
            border: 1px solid #d4af37;
            color: #fef3c7;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-sapphire-primary:hover {
            background: linear-gradient(135deg, #1a365d, #334e68);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-sapphire-secondary {
            background-color: #f0f4f8;
            border: 1px solid #9fb3c8;
            color: #334e68;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-sapphire-secondary:hover {
            background-color: #e2e8f0;
            color: #102a43;
            transform: translateY(-1px);
        }

        .sapphire-hr {
            border-color: #9fb3c8 !important;
            opacity: 0.25;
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
        <div class="card sapphire-card-container mx-auto border-0 rounded-3" style="max-width: 700px;">
            <div class="card-header bg-transparent py-3 border-0 text-center">
                <h5 class="card-title m-0 fw-bold">🏛️ Form Edit Nilai Siswa</h5>
                <p class="text-secondary small m-0 mt-1">Pengajar: <span class="fw-semibold text-dark"><?= htmlspecialchars($nama_guru_login); ?></span></p>
            </div>
            
            <hr class="sapphire-hr my-2 mb-4">

            <div class="card-body p-0">
                <form action="aksi_edit_nilai.php" method="POST">
                    <input type="hidden" name="id" value="<?= $data['id']; ?>">
                    <input type="hidden" name="siswa_id" value="<?= $data['siswa_id']; ?>">
                    <!-- mapel_id sekarang otomatis terisi dengan benar sesuai data di database -->
                    <input type="hidden" name="mapel_id" value="<?= $mapel_id; ?>">

                    <!-- Informasi Siswa & Kelas (Terkunci / Readonly) -->
                    <div class="mb-3">
                        <label class="form-label small">Siswa & Kelas</label>
                        <input type="text" class="form-control bg-light text-dark fw-semibold" value="<?= htmlspecialchars(($data['nama_siswa'] ?? '') . ' (Kelas: ' . ($data['kelas'] ?? '-') . ')'); ?>" readonly>
                    </div>

                    <!-- Mata Pelajaran (Otomatis Sesuai Data Asli) -->
                    <div class="mb-3">
                        <label class="form-label small">Mata Pelajaran</label>
                        <input type="text" class="form-control bg-light text-dark fw-semibold" value="<?= htmlspecialchars($nama_mapel); ?>" readonly>
                        <div class="form-text text-muted small">Mata pelajaran dikunci otomatis sesuai data nilai yang dipilih.</div>
                    </div>

                    <!-- KKM -->
                    <div class="mb-3">
                        <label for="nilai_kkm" class="form-label small">KKM</label>
                        <input type="number" name="nilai_kkm" id="nilai_kkm" class="form-control" value="<?= $data['nilai_kkm']; ?>" required>
                    </div>

                    <!-- Nilai Pengetahuan -->
                    <div class="mb-3">
                        <label for="nilai_pengetahuan" class="form-label small">Nilai Pengetahuan</label>
                        <input type="number" name="nilai_pengetahuan" id="nilai_pengetahuan" class="form-control" value="<?= $data['nilai_pengetahuan']; ?>" required>
                    </div>

                    <!-- Nilai Keterampilan -->
                    <div class="mb-3">
                        <label for="nilai_keterampilan" class="form-label small">Nilai Keterampilan</label>
                        <input type="number" name="nilai_keterampilan" id="nilai_keterampilan" class="form-control" value="<?= $data['nilai_keterampilan']; ?>" required>
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-4">
                        <label for="keterangan" class="form-label small">Keterangan</label>
                        <input type="text" name="keterangan" id="keterangan" class="form-control" value="<?= htmlspecialchars($data['keterangan'] ?? ''); ?>">
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="nilai_siswa_guru rpl 1.php?kelas=<?= urlencode($data['kelas'] ?? ''); ?>&mapel=<?= urlencode($nama_mapel); ?>" class="btn btn-sapphire-secondary btn-sm px-4 py-2">Kembali</a>
                        <button type="submit" name="update" class="btn btn-sapphire-primary btn-sm px-4 py-2">Update Nilai</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Panggil Footer Terpusat -->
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