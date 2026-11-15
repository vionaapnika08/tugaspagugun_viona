<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/** @var mysqli $koneksi */
require_once('koneksi.php');

// Query SQL dengan JOIN ke tabel guru, mapel, dan siswa
$sql = "SELECT mapel.id AS mapel_id, mapel.kode_mapel, mapel.nama_mapel, 
               mengajar.id AS mengajar_id, siswa.nis, siswa.nama_siswa, siswa.kelas,
               guru.nama AS nama_guru
        FROM mengajar
        JOIN mapel ON mengajar.mapel_id = mapel.id
        JOIN siswa ON mengajar.siswa_id = siswa.id
        LEFT JOIN guru ON mapel.guru_id = guru.id
        ORDER BY mapel.kode_mapel ASC, siswa.kelas ASC";

$hasil = mysqli_query($koneksi, $sql);
$data = [];

if ($hasil && mysqli_num_rows($hasil) > 0) {
  while($row = mysqli_fetch_assoc($hasil)){
    $data[] = $row;
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Guru Mengajar - Royal Emerald Theme</title>
    <!-- Link CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama Tema Kerajaan Yunani (Nuansa Emerald & Emas) */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #f0f7f4 0%, #e1ede7 50%, #d0e4dc 100%);
            background-attachment: fixed;
            color: #2b3e34;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR: Memastikan navbar aman dari konflik layout */
        .navbar {
            position: relative;
            z-index: 1050;
            background-color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* Judul dengan font ala Prasasti Yunani */
        h2 {
            font-family: 'Cinzel', serif;
            color: #143826;
        }
        .text-muted {
            color: #6c7d73 !important;
        }

        /* Kontainer Efek Marmer & Kaca */
        .royal-container {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.35); /* Garis emas */
            box-shadow: 0 12px 35px 0 rgba(20, 56, 38, 0.12);
            border-radius: 1.25rem;
            padding: 2.5rem !important;
            margin-top: 3rem;
            margin-bottom: 3rem;
        }

        /* Form Controls khusus di dalam halaman ini */
        .royal-container .form-control, 
        .royal-container .form-select {
            border: 1px solid #a4c4b5;
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(255, 255, 255, 0.9);
        }
        .royal-container .form-control:focus, 
        .royal-container .form-select:focus {
            border-color: #20603d;
            box-shadow: 0 0 0 0.25rem rgba(32, 96, 61, 0.15);
        }
        .royal-container .form-label, 
        .royal-container span {
            color: #143826;
            font-weight: 500;
        }

        /* Tabel Styling Tema Royal Emerald */
        .table-emerald {
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            border-radius: 0.75rem;
            border: 1px solid rgba(212, 175, 55, 0.25);
        }

        .table-emerald thead th {
            background: linear-gradient(135deg, #143826, #20603d);
            color: #f3e9d2; /* Teks emas muda */
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 14px 16px;
        }

        .table-emerald tbody td {
            padding: 12px 16px;
            vertical-align: middle;
        }
        
        .table-emerald tbody tr {
            transition: all 0.2s ease-in-out;
            border-bottom: 1px solid rgba(164, 196, 181, 0.3);
        }

        .table-emerald tbody tr:hover {
            background-color: rgba(225, 237, 231, 0.6);
        }

        /* Tombol Aksi Khas Istana Emerald */
        .btn-emerald-warning {
            background-color: #fef9e7;
            border: 1px solid #d4af37;
            color: #7d6608;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-emerald-warning:hover {
            background-color: #fcf3cf;
            color: #513e02;
            transform: translateY(-1px);
        }

        .btn-emerald-danger {
            background-color: #fadbd8;
            border: 1px solid #e74c3c;
            color: #78281f;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-emerald-danger:hover {
            background-color: #f5b7b1;
            color: #512e2f;
            transform: translateY(-1px);
        }

        /* Paginasi */
        .pagination .page-item .page-link {
            color: #143826;
            border-color: #a4c4b5;
        }
        .pagination .page-item.active .page-link {
            background-color: #20603d;
            border-color: #20603d;
            color: #fff;
        }
    </style>
</head>
<body>

    <!-- Panggil Navbar -->
    <?php require_once('navbar.php'); ?>

    <!-- Pembungkus khusus agar style kaca/marmer tidak merusak elemen luar -->
    <div class="container royal-container">
        <h2 class="text-center fw-bold mb-4">🏛️ Daftar Guru Mengajar</h2>

        <!-- Bagian Kontrol Atas (Tampilkan entries & Cari) -->
        <div class="row align-items-center mb-3">
            <div class="col-md-6 d-flex align-items-center gap-2">
                <span>Tampilkan</span>
                <select class="form-select form-select-sm" style="width: 80px;">
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
                <span>data per halaman</span>
            </div>
            <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2 mt-2 mt-md-0">
                <label for="cari" class="form-label m-0">Cari:</label>
                <input type="text" id="cari" class="form-control form-control-sm" style="max-width: 200px;" placeholder="Cari data...">
            </div>
        </div>

        <!-- Tabel Data -->
        <div class="table-responsive">
            <table class="table table-emerald align-middle mb-0">
              <thead>
                <tr class="text-center">
                  <th style="width: 6%;">No ↕</th>
                  <th style="width: 24%;">Nama Guru ↕</th>
                  <th style="width: 12%;">Kelas ↕</th>
                  <th style="width: 30%;">Nama Mata Pelajaran ↕</th>
                  <th style="width: 16%;">Kode Mata Pelajaran ↕</th>
                  <th style="width: 12%;">Aksi ↕</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if (!empty($data)) {
                    $no = 1;
                    foreach ($data as $row) {
                ?>
                  <tr>
                    <td class="text-center fw-bold text-secondary"><?php echo $no++; ?></td>
                    <td class="fw-semibold"><?php echo htmlspecialchars($row['nama_guru'] ?? '-'); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($row['kelas'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_mapel'] ?? '-'); ?></td>
                    <td class="text-center"><code><?php echo htmlspecialchars($row['kode_mapel'] ?? '-'); ?></code></td>
                    <td class="text-center">
                      <a href="form_edit_mengajar.php?id=<?php echo $row['mengajar_id']; ?>" class="btn btn-emerald-warning btn-sm px-2 py-1">Edit</a>
                      <a href="aksi_hapus_mengajar.php?id=<?php echo $row['mengajar_id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" class="btn btn-emerald-danger btn-sm px-2 py-1">Hapus</a>
                    </td>
                  </tr>
                <?php 
                    } 
                } else {
                ?>
                  <tr>
                    <td colspan="6" class="text-center text-muted py-4">Tidak ada data guru mengajar di tabel.</td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
        </div>

        <!-- Bagian Navigasi Bawah -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-3">
            <div class="text-muted small mb-2 mb-md-0">
                Menampilkan halaman 1 dari 1
            </div>
            <nav>
                <ul class="pagination pagination-sm m-0">
                    <li class="page-item disabled"><span class="page-link">Sebelumnya</span></li>
                    <li class="page-item active"><span class="page-link">1</span></li>
                    <li class="page-item disabled"><span class="page-link">Selanjutnya</span></li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- Panggil Footer (Tanpa tag penutup duplikat di bawahnya) -->
    <?php 
    if (file_exists('footer.php')) {
        require_once("footer.php"); 
    } else {
        echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>';
        echo '</body></html>';
    }
    ?>
</body>
</html>