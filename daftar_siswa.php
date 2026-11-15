<?php 
// Memulai session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Memanggil koneksi database
/** @var mysqli $koneksi */
require_once 'koneksi.php'; 

// Cek apakah user sudah login berdasarkan session 'id' dari tabel users
if (!isset($_SESSION['id'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}

$user_id_login = $_SESSION['id']; 

// Query SQL dengan filter kelas 11 RPL 1 dan role siswa
$sql = "SELECT users.username, users.role, siswa.nama_siswa, siswa.kelas 
        FROM siswa 
        JOIN users ON siswa.user_id = users.id 
        WHERE users.role = 'siswa' AND siswa.kelas = '11 RPL 1'";

$hasil = mysqli_query($koneksi, $sql);
$data = [];

if ($hasil && mysqli_num_rows($hasil) > 0) {
    while ($row = mysqli_fetch_assoc($hasil)) {
        $data[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - 11 RPL 1 - Royal Ruby Dark Theme</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama Tema Kerajaan Dark Ruby & Gold */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #180b0b 0%, #261212 50%, #1f0f0f 100%);
            background-attachment: fixed;
            color: #e6d7d7;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR: Diubah ke sticky dan z-index tertinggi agar dropdown & hamburger berfungsi */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 9999 !important;
            background-color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        /* Judul dengan font ala Prasasti Yunani */
        h1, h2 {
            font-family: 'Cinzel', serif;
            color: #fef3c7 !important;
        }
        .text-muted {
            color: #d4b8b8 !important;
        }

        /* Card Kontainer dengan Efek Kaca Gelap & Emas */
        .ruby-card-container {
            background: rgba(31, 16, 16, 0.85);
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

        /* Form Controls */
        .ruby-card-container .form-control, 
        .ruby-card-container .form-select {
            border: 1px solid #573333;
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(26, 13, 13, 0.8);
            color: #fef3c7 !important;
        }
        .ruby-card-container .form-control:focus, 
        .ruby-card-container .form-select:focus {
            border-color: #d4af37;
            background-color: rgba(31, 16, 16, 0.95);
            color: #fef3c7 !important;
            box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.15);
        }
        .ruby-card-container .form-control::placeholder {
            color: #d4b8b8 !important;
        }

        /* Tabel Styling Tema Dark Ruby */
        .table-ruby {
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            border-radius: 0.75rem;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        .table-ruby thead th {
            background: linear-gradient(135deg, #381010, #521919);
            color: #fce8b2 !important;
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 14px 16px;
        }

        /* Baris isi tabel menggunakan latar belakang terang/krem lembut agar teks gelap sangat jelas terbaca */
        .table-ruby tbody td {
            padding: 12px 16px;
            vertical-align: middle;
            border-bottom: 1px solid rgba(87, 51, 51, 0.3);
            background-color: rgba(245, 235, 235, 0.92);
            color: #2c1616 !important;
        }
        
        .table-ruby tbody tr:hover td {
            background-color: rgba(255, 245, 245, 1);
        }

        /* Badge Custom Warna Ruby & Gold */
        .badge-ruby {
            background: linear-gradient(135deg, #521919, #6e2222);
            color: #fce8b2 !important;
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 50rem;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        .badge-kelas-ruby {
            background-color: #521919;
            color: #fce8b2 !important;
            font-weight: 600;
            padding: 0.4em 0.7em;
            border-radius: 0.4rem;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        /* Paginasi */
        .pagination .page-item .page-link {
            background-color: #261212;
            color: #fce8b2 !important;
            border-color: #573333;
        }
        .pagination .page-item .page-link:hover {
            background-color: #381010;
            color: #fef3c7 !important;
            border-color: #d4af37;
        }
        .pagination .page-item.active .page-link {
            background-color: #521919;
            border-color: #d4af37;
            color: #fce8b2 !important;
        }

        .ruby-hr {
            border-color: #d4af37 !important;
            opacity: 0.3;
        }
    </style>
</head>
<body>

    <!-- Memanggil Navbar Terpusat di dalam body -->
    <?php 
    if (file_exists('navbar.php')) {
        require_once('navbar.php'); 
    }
    ?>

    <!-- TAMPILAN HALAMAN UTAMA -->
    <div class="container my-4">
        <div class="ruby-card-container">

            <!-- Header & Judul Halaman -->
            <div class="text-center mb-3">
                <h2 class="fw-bold fs-2 m-0 text-white">🏛️ Daftar Siswa Kelas 11 RPL 1</h2>
                
            </div>
            
            <hr class="ruby-hr mb-4">

            <!-- Fitur Tampilkan & Kolom Pencarian -->
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div class="d-flex align-items-center">
                    <span class="me-2 text-muted small">Tampilkan</span>
                    <select class="form-select form-select-sm w-auto me-2">
                        <option value="5">5</option>
                        <option value="10" selected>10</option>
                        <option value="15">15</option>
                    </select>
                    <span class="text-muted small">data per halaman</span>
                </div>
                <div class="d-flex align-items-center">
                    <span class="me-2 text-muted small">Cari:</span>
                    <input type="text" id="cari" class="form-control form-control-sm" placeholder="Ketik nama..." style="width: 180px;">
                </div>
            </div>

            <!-- Card Pembungkus Tabel -->
            <div class="card border-0 bg-transparent">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-ruby align-middle mb-0">
                            <thead class="text-center">
                                <tr>
                                    <th scope="col" style="width: 10%;">No</th>
                                    <th scope="col" style="width: 25%;">Username</th>
                                    <th scope="col" style="width: 20%;">Role</th>
                                    <th scope="col" style="width: 25%;">Nama Lengkap</th>
                                    <th scope="col" style="width: 20%;">Kelas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($data)) {
                                    $no = 1;
                                    foreach ($data as $siswa) {
                                ?>
                                    <tr>
                                       <th scope="row" class="text-center" style="color: #5c3a3a !important;"><?php echo $no++; ?></th>
                                       <td class="text-center fw-semibold" style="color: #2c1616 !important;"><?php echo htmlspecialchars($siswa['username']); ?></td>
                                       <td class="text-center">
                                           <span class="badge badge-ruby text-uppercase">
                                               <?php echo htmlspecialchars($siswa['role']); ?>
                                           </span>
                                       </td>
                                       <td class="fw-semibold" style="color: #2c1616 !important;"><?php echo htmlspecialchars($siswa['nama_siswa']); ?></td>
                                       <td class="text-center">
                                           <span class="badge badge-kelas-ruby"><?php echo htmlspecialchars($siswa['kelas']); ?></span>
                                       </td>
                                    </tr>
                                <?php 
                                    } 
                                } else {
                                ?>
                                    <tr>
                                      <td colspan="5" class="text-center text-muted py-4" style="background-color: rgba(245, 235, 235, 0.92); color: #2c1616 !important;">Tidak ada data siswa untuk kelas 11 RPL 1.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Bagian Bawah Tabel (Pagination Info) -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
                <span class="text-muted small mb-2 mb-md-0">Menampilkan halaman 1 dari 1</span>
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

    <!-- Panggil Footer Terpusat -->
    <?php 
    if (file_exists('footer.php')) {
        require_once "footer.php"; 
    } else {
        echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>';
        echo '</body></html>';
    }
    ?>

    <!-- Script JavaScript untuk Pencarian Interaktif -->
    <script>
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