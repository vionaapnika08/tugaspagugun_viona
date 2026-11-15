<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
/** @var mysqli $koneksi */
require_once 'koneksi.php'; // Pastikan file koneksi database terhubung

// 1. Ambil ID mapel dari URL (misal: form_edit.php?id=1)
$id_mapel = $_GET['id'] ?? '';

// Jika ID tidak ada di URL, kembalikan ke halaman tabel
if (empty($id_mapel)) {
    echo "<script>alert('ID Mata Pelajaran tidak ditemukan!'); window.location.href='tabel_mapel.php';</script>";
    exit;
}

// Amankan input ID dari SQL Injection
$id_mapel = mysqli_real_escape_string($koneksi, $id_mapel);

// 2. Query untuk mengambil data mapel berdasarkan ID
$sql_mapel = "SELECT * FROM mapel WHERE id = '$id_mapel'";
$query_mapel = mysqli_query($koneksi, $sql_mapel);
$data_mapel = mysqli_fetch_assoc($query_mapel);

// Jika data mapel tidak ditemukan di database
if (!$data_mapel) {
    echo "<script>alert('Data Mata Pelajaran tidak ditemukan di database!'); window.location.href='tabel_mapel.php';</script>";
    exit;
}

// 3. Query untuk mengambil semua data guru (diurutkan berdasarkan nama)
$sql_guru = "SELECT * FROM guru ORDER BY nama ASC";
$query_guru = mysqli_query($koneksi, $sql_guru);

if (!$query_guru) {
    die("Query Error: " . mysqli_error($koneksi));
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Edit Mata Pelajaran - Royal Purple Theme</title>
    <!-- Link CSS Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama Tema Ungu Kerajaan + Background Foto */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(rgba(18, 8, 28, 0.45), rgba(21, 9, 36, 0.6)), 
                        url('img/edit_mapel.jpg') no-repeat center center fixed;
            background-size: cover;
            background-attachment: fixed;
            color: #ebdff7;
            min-height: 100vh;
        }

        /* CSS KHUSUS NAVBAR: Supaya teks menu & profil di navbar kelihatan jelas dan rapi */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 9999 !important;
            background-color: rgba(32, 16, 51, 0.85) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        .navbar .nav-link, 
        .navbar .navbar-brand {
            color: #fef3c7 !important; /* Warna teks menu navbar jadi keemasan/terang */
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

        /* Judul dengan font ala Prasasti Yunani & Aksen Gold */
        h1, h2, h3, h4, h5 {
            font-family: 'Cinzel', serif;
            color: #fef3c7 !important;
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
            position: relative;
            z-index: 1;
        }

        /* Form Controls Tema Ungu Transparan */
        .purple-card-container .form-control, 
        .purple-card-container .form-select {
            border: 1px solid rgba(92, 59, 128, 0.7);
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(21, 9, 36, 0.45);
            color: #fef3c7 !important;
        }
        .purple-card-container .form-control:focus, 
        .purple-card-container .form-select:focus {
            border-color: #d4af37;
            background-color: rgba(32, 16, 51, 0.75);
            color: #fef3c7 !important;
            box-shadow: 0 0 0 0.25rem rgba(111, 66, 193, 0.25);
        }
        .purple-card-container .form-control::placeholder {
            color: rgba(209, 184, 235, 0.6) !important;
        }

        /* Tombol Kustom Ungu Kerajaan */
        .btn-purple {
            background: linear-gradient(135deg, #6f42c1, #5a32a3);
            border: 1px solid rgba(212, 175, 55, 0.4);
            color: #fef3c7;
            font-weight: 600;
        }
        .btn-purple:hover {
            background: linear-gradient(135deg, #5a32a3, #472685);
            color: #fff;
            border-color: #d4af37;
        }
        
        .purple-hr {
            border-color: #d4af37 !important;
            opacity: 0.4;
        }
    </style>
  </head>
  <body>

    <!-- Panggil Navbar di dalam body -->
    <?php 
    if (file_exists('navbar.php')) {
        require_once 'navbar.php'; 
    }
    ?>

    <!-- Awal Form Edit Mata Pelajaran -->
    <div class="container my-5">
      <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
          
          <div class="purple-card-container">
            <div class="text-center mb-3">
              <h3 class="mb-1 fw-bold">🏛️ Form Edit Mata Pelajaran</h3>
              <p class="text-muted small m-0 mt-1">Perbarui kode, nama mata pelajaran, dan guru pengampu.</p>
            </div>
              
            <hr class="purple-hr mb-4">

            <form action="aksi_edit_mapel.php" method="POST">
              <!-- Input Hidden untuk menyimpan ID Mapel -->
              <input type="hidden" name="id" value="<?= htmlspecialchars($data_mapel['id']); ?>">
              
              <!-- Input Kode Mapel -->
              <div class="mb-3">
                <label for="kode_mapel" class="form-label small fw-semibold text-light">Kode Mata Pelajaran</label>
                <input type="text" class="form-control" id="kode_mapel" name="kode_mapel" value="<?= htmlspecialchars($data_mapel['kode_mapel']); ?>" required>
              </div>

              <!-- Input Nama Mapel -->
              <div class="mb-3">
                <label for="nama_mapel" class="form-label small fw-semibold text-light">Nama Mata Pelajaran</label>
                <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" value="<?= htmlspecialchars($data_mapel['nama_mapel']); ?>" required>
              </div>

              <!-- Select Pilih Guru -->
              <div class="mb-4">
                <label for="guru" class="form-label small fw-semibold text-light">Pilih Guru</label>
                <select class="form-select" id="guru" name="id_guru" required>
                  <option value="" disabled>-- Pilih Guru --</option>
                  <?php while ($guru = mysqli_fetch_assoc($query_guru)) : ?>
                    <!-- Cek apakah id guru cocok dengan guru_id pada data_mapel -->
                    <?php $selected = ($guru['id'] == $data_mapel['guru_id']) ? 'selected' : ''; ?>
                    <option value="<?= $guru['id']; ?>" <?= $selected; ?>>
                      <?= htmlspecialchars($guru['nama']); ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>

              <!-- Tombol Aksi -->
              <div class="d-flex gap-2 justify-content-end mt-4">
                <a href="tabel_mapel.php" class="btn btn-secondary px-4">Batal / Kembali</a>
                <button type="submit" name="update" class="btn btn-purple px-4">Update Data</button>
              </div>
            </form>

          </div>

        </div>
      </div>
    </div>
    <!-- Akhir Form Edit Mata Pelajaran -->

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