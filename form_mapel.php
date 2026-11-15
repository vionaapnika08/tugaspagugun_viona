<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
/** @var mysqli $koneksi */
require_once('koneksi.php');

// 1. Query data guru
$sql = "SELECT * FROM guru ORDER BY nama ASC";
$query_guru = mysqli_query($koneksi, $sql); 

if (!$query_guru) {
    die("Query Error: " . mysqli_error($koneksi));
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Mata Pelajaran</title>
    <!-- Link CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama Tema Kerajaan Yunani (Nuansa Amethyst & Emas) + Background Foto */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(rgba(61, 35, 62, 0.45), rgba(40, 20, 41, 0.6)), 
                        url('img/emas.jpg') no-repeat center center fixed;
            background-size: cover;
            background-attachment: fixed;
            color: #f8f5fa;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR: Efek Transparan Blur & Penyesuaian Teks */
        .navbar {
            position: relative;
            z-index: 1050;
            background-color: rgba(61, 35, 62, 0.8) !important;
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
            background-color: #3d233e;
            border: 1px solid rgba(197, 160, 89, 0.3);
        }
        .navbar .dropdown-item {
            color: #f8f5fa;
        }
        .navbar .dropdown-item:hover {
            background-color: rgba(92, 53, 94, 0.6);
            color: #fce8b2;
        }

        /* Judul dengan font ala Prasasti Yunani */
        h3 {
            font-family: 'Cinzel', serif;
            color: #fce8b2;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }
        .text-muted {
            color: #e2d7e8 !important;
        }

        /* Wrapper Kontainer Efek Kaca & Marmer Amethyst Transparan */
        .amethyst-card-container {
            background: rgba(255, 255, 255, 0.22); /* Transparan agar foto latar belakang kelihatan */
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(197, 160, 89, 0.45);
            box-shadow: 0 15px 35px 0 rgba(0, 0, 0, 0.6);
            border-radius: 1.25rem;
            padding: 2.5rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
            color: #f8f5fa;
        }

        /* Form Controls Transparan */
        .form-control, .form-select {
            border: 1px solid rgba(197, 160, 89, 0.5);
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(61, 35, 62, 0.45);
            color: #fff !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #fce8b2;
            background-color: rgba(61, 35, 62, 0.75);
            color: #fff !important;
            box-shadow: 0 0 0 0.25rem rgba(197, 160, 89, 0.25);
        }
        .form-control::placeholder {
            color: rgba(248, 245, 250, 0.6) !important;
        }
        .form-label {
            color: #fce8b2;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
        }

        /* Tombol Khas Istana Amethyst */
        .btn-amethyst-primary {
            background: linear-gradient(135deg, #3d233e, #5c355e);
            border: 1px solid #c5a059;
            color: #fce8b2;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-amethyst-primary:hover {
            background: linear-gradient(135deg, #4d2d4f, #6d416f);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-amethyst-secondary {
            background-color: rgba(252, 248, 238, 0.85);
            border: 1px solid #c5a059;
            color: #735312;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-amethyst-secondary:hover {
            background-color: #f7eddc;
            color: #523b0c;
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
          
          <!-- Card Pembungkus dengan Efek Amethyst -->
          <div class="card amethyst-card-container border-0">
            <div class="card-body p-0">
              
              <h3 class="mb-4 fw-bold text-center">🏛️ Form Mata Pelajaran</h3>
              
              <form action="aksi_tambah_mapel.php" method="POST">
                
                <div class="mb-3">
                  <label for="kode_mapel" class="form-label small">Kode Mata Pelajaran</label>
                  <input type="text" class="form-control" id="kode_mapel" name="kode_mapel" placeholder="Contoh: MP001" required>
                </div>

                <div class="mb-3">
                  <label for="nama_mapel" class="form-label small">Nama Mata Pelajaran</label>
                  <input type="text" class="form-control" id="nama_mapel" name="nama_mapel" placeholder="Contoh: Pemrograman Web" required>
                </div>

                <div class="mb-4">
                  <label for="guru" class="form-label small">Pilih Guru</label>
                  <select class="form-select" id="guru" name="id_guru" required>
                    <option value="" selected disabled>-- Pilih Guru --</option>
                    <?php while ($guru = mysqli_fetch_assoc($query_guru)) : ?>
                      <option value="<?= $guru['id']; ?>" class="text-dark">
                        <?= htmlspecialchars($guru['nama']); ?>
                      </option>
                    <?php endwhile; ?>
                  </select>
                </div>

                <div class="d-flex gap-2 justify-content-end">
                  <button type="submit" name="simpan" class="btn btn-amethyst-primary px-4 py-2">Simpan Data</button>
                  <a href="tabel_mapel.php" class="btn btn-amethyst-secondary px-4 py-2">Kembali</a>
                </div>
              </form>

            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Panggil Footer -->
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