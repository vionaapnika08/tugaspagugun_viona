<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/** @var mysqli $koneksi */
require_once('koneksi.php');

// 1. Ambil ID dan Nama Guru dari Session
$guru_id_login   = $_SESSION['guru_id'] ?? 0;
$nama_guru_login = $_SESSION['nama_guru'] ?? $_SESSION['nama'] ?? $_SESSION['username'] ?? 'Guru Pengajar';

$data = [];
$nama_mapel_pengajar = 'Belum Ada Mapel';

// 2. Query dinamis berdasarkan guru_id yang sedang login (diperbaiki dengan JOIN ke tabel siswa)
if ($guru_id_login > 0) {
    $sql = "SELECT DISTINCT mapel.id AS mapel_id, mapel.kode_mapel, mapel.nama_mapel, siswa.kelas
            FROM mengajar
            JOIN mapel ON mapel.id = mengajar.mapel_id
            JOIN siswa ON siswa.id = mengajar.siswa_id
            WHERE mengajar.guru_id = ?
            ORDER BY siswa.kelas ASC";

    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("i", $guru_id_login);
    $stmt->execute();
    $hasil = $stmt->get_result();

    if ($hasil && $hasil->num_rows > 0) {
        while ($row = $hasil->fetch_assoc()) {
            $data[] = $row;
            if ($nama_mapel_pengajar === 'Belum Ada Mapel') {
                $nama_mapel_pengajar = $row['nama_mapel'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kelas yang Diajar - Royal Sapphire Theme</title>
    <!-- Bootstrap CSS 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon panah sorting -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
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
        h1 {
            font-family: 'Cinzel', serif;
            color: #102a43;
        }
        .text-secondary, .text-muted {
            color: #627d98 !important;
        }

        /* Card Kontainer / Pembungkus dengan Efek Kaca & Marmer Sapphire */
        .sapphire-card-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.35); /* Sentuhan garis emas */
            box-shadow: 0 10px 30px 0 rgba(16, 42, 67, 0.1);
            border-radius: 1rem;
            padding: 2.5rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        /* Form Controls */
        .sapphire-card-container .form-control, 
        .sapphire-card-container .form-select {
            border: 1px solid #9fb3c8;
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(255, 255, 255, 0.9);
        }
        .sapphire-card-container .form-control:focus, 
        .sapphire-card-container .form-select:focus {
            border-color: #102a43;
            box-shadow: 0 0 0 0.25rem rgba(16, 42, 67, 0.15);
        }

        /* Tabel Styling Tema Sapphire */
        .table-sapphire {
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            border-radius: 0.75rem;
            border: 1px solid rgba(212, 175, 55, 0.25);
        }

        .table-sapphire thead th {
            background: linear-gradient(135deg, #102a43, #243b53);
            color: #fef3c7; /* Teks warna emas kuil */
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 14px 16px;
        }

        .table-sapphire tbody td {
            padding: 12px 16px;
            vertical-align: middle;
        }
        
        .table-sapphire tbody tr {
            transition: all 0.2s ease-in-out;
            border-bottom: 1px solid rgba(159, 179, 200, 0.25);
        }

        .table-sapphire tbody tr:hover {
            background-color: rgba(226, 232, 240, 0.6);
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

        .sort-icon {
            color: #9fb3c8;
            font-size: 12px;
            margin-left: 5px;
        }
        .sort-icon.active {
            color: #fef3c7;
        }

        .sapphire-hr {
            border-color: #9fb3c8 !important;
            opacity: 0.25;
        }
    </style>
</head>
<body>

    <!-- Memanggil Navbar Terpusat di dalam body agar dropdown berfungsi -->
    <?php 
    if (file_exists('navbar.php')) {
        require_once('navbar.php'); 
    }
    ?>

    <!-- TAMPILAN HALAMAN UTAMA -->
    <div class="container my-4">
        <div class="sapphire-card-container">

            <!-- Header & Judul Halaman -->
            <div class="text-center mb-3">
                <h1 class="fw-bold fs-2 m-0">🏛️ Daftar Kelas yang Diajar</h1>
                <p class="text-secondary small m-0 mt-1">Pengelolaan kelas mata pelajaran <span class="fw-semibold text-dark"><?= htmlspecialchars($nama_mapel_pengajar); ?></span> oleh <span class="fw-semibold text-dark"><?= htmlspecialchars($nama_guru_login); ?></span>.</p>
            </div>
            
            <hr class="sapphire-hr mb-4">

            <!-- Fitur Tampilkan & Kolom Pencarian -->
            <div class="row align-items-center mb-3">
                <div class="col-md-6 d-flex align-items-center gap-2">
                    <span class="text-secondary small">Tampilkan</span>
                    <select id="limitSelect" class="form-select form-select-sm" style="width: 70px;">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                    <span class="text-secondary small">data per halaman</span>
                </div>
                <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2 mt-2 mt-md-0">
                    <label for="cari" class="form-label m-0 text-secondary small">Cari:</label>
                    <input type="text" id="cari" class="form-control form-control-sm" placeholder="Ketik kelas/mapel..." style="width: 200px !important;">
                </div>
            </div>

            <!-- Pembungkus Tabel -->
            <div class="table-responsive">
                <table class="table table-sapphire align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 10%;">
                                <div class="d-flex justify-content-between align-items-center">
                                    No <i class="fa-solid fa-caret-up sort-icon active"></i>
                                </div>
                            </th>
                            <th style="width: 25%;">
                                <div class="d-flex justify-content-between align-items-center">
                                    Kelas <i class="fa-solid fa-sort sort-icon"></i>
                                </div>
                            </th>
                            <th style="width: 35%;">
                                <div class="d-flex justify-content-between align-items-center">
                                    Mata Pelajaran <i class="fa-solid fa-sort sort-icon"></i>
                                </div>
                            </th>
                            <th style="width: 15%;">
                                <div class="d-flex justify-content-between align-items-center">
                                    Jumlah Siswa <i class="fa-solid fa-sort sort-icon"></i>
                                </div>
                            </th>
                            <th style="width: 15%;">
                                <div class="d-flex justify-content-between align-items-center">
                                    Aksi <i class="fa-solid fa-sort sort-icon"></i>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($data)) {
                            $no = 1;
                            foreach ($data as $row) {
                                // Hitung jumlah siswa secara otomatis berdasarkan nama kelas
                                $kelas_sekarang = mysqli_real_escape_string($koneksi, $row['kelas']);
                                $q_jml = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM siswa WHERE kelas = '$kelas_sekarang'");
                                $d_jml = mysqli_fetch_assoc($q_jml);
                                $jumlah_siswa = $d_jml['total'] ?? 0;
                        ?>
                            <tr>
                                <!-- Kolom 1: No -->
                                <td class="fw-bold text-center text-secondary"><?php echo $no++; ?></td>
                                
                                <!-- Kolom 2: Kelas -->
                                <td class="fw-semibold text-dark"><?php echo htmlspecialchars($row['kelas'] ?? '-'); ?></td>
                                
                                <!-- Kolom 3: Mata Pelajaran -->
                                <td class="text-dark"><?php echo htmlspecialchars($row['nama_mapel'] ?? '-'); ?></td>
                                
                                <!-- Kolom 4: Jumlah Siswa (Dinamis dari Database) -->
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border border-secondary px-2 py-1">
                                        <?php echo $jumlah_siswa; ?> siswa
                                    </span>
                                </td>
                                
                                <!-- Kolom 5: Aksi (Mengarahkan ke halaman daftar nilai siswa dengan parameter kelas & mapel_id) -->
                                <td class="text-center">
                                    <a href="nilai_siswa_guru rpl 1.php?kelas=<?php echo urlencode($row['kelas']); ?>&mapel_id=<?php echo urlencode($row['mapel_id']); ?>" class="btn btn-sapphire-primary btn-sm px-3 py-1">Lihat</a>
                                </td>
                            </tr>
                        <?php 
                            } 
                        } else {
                        ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Tidak ada data kelas yang diajar.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <!-- Bagian Bawah Tabel (Pagination Info) -->
            <div class="row align-items-center mt-4">
                <div class="col-md-6 text-secondary small mb-2 mb-md-0">
                    Menampilkan halaman 1 dari 1
                </div>
                <div class="col-md-6 d-flex justify-content-md-end">
                    <nav>
                        <ul class="pagination pagination-sm m-0">
                            <li class="page-item disabled"><a class="page-link" href="#">Sebelumnya</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item disabled"><a class="page-link" href="#">Selanjutnya</a></li>
                        </ul>
                    </nav>
                </div>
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

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript untuk Filter Tampilkan & Pencarian -->
    <script>
    document.getElementById('limitSelect').addEventListener('change', function() {
        let limit = parseInt(this.value);
        let tableRows = document.querySelectorAll('tbody tr');
        
        if (tableRows.length === 1 && tableRows[0].querySelector('td').getAttribute('colspan')) {
            return;
        }

        tableRows.forEach(function(row, index) {
            if (index < limit) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    document.getElementById('cari').addEventListener('keyup', function() {
        let keyword = this.value.toLowerCase();
        let tableRows = document.querySelectorAll('tbody tr');

        tableRows.forEach(function(row) {
            if (row.cells.length <= 1) return;
            let text = row.textContent.toLowerCase();
            if (text.includes(keyword)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
    </script>
</body>
</html>