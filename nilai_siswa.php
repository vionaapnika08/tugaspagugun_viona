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

// 1. Query mengambil data profil siswa berdasarkan user_id
$stmt_siswa = $koneksi->prepare("SELECT * FROM siswa WHERE user_id = ?");
$stmt_siswa->bind_param("i", $user_id_login);
$stmt_siswa->execute();
$result_siswa = $stmt_siswa->get_result();
$data_siswa = $result_siswa->fetch_assoc();

// Jika data siswa tidak ditemukan / akun ini bukan siswa
if (!$data_siswa) {
    echo "<script>alert('Data profil siswa untuk akun ini belum diatur di database!'); window.location='index.php';</script>";
    exit;
}

// Ambil ID siswa yang sebenarnya untuk relasi ke nilai rapor
$siswa_id_aktif = $data_siswa['id'];

// 2. Query mengambil daftar nilai rapor murni milik siswa yang sedang login saja
$stmt_nilai = $koneksi->prepare("SELECT nr.*, m.nama_mapel 
                                 FROM nilai_rapor nr 
                                 JOIN mapel m ON nr.mapel_id = m.id 
                                 WHERE nr.siswa_id = ?");
$stmt_nilai->bind_param("i", $siswa_id_aktif);
$stmt_nilai->execute();
$result_nilai = $stmt_nilai->get_result();

// 3. Query menghitung rata-rata total nilai khusus siswa yang sedang login
$stmt_avg = $koneksi->prepare("SELECT AVG((nilai_pengetahuan + nilai_keterampilan) / 2) as rata_rata_total 
                               FROM nilai_rapor 
                               WHERE siswa_id = ?");
$stmt_avg->bind_param("i", $siswa_id_aktif);
$stmt_avg->execute();
$result_avg = $stmt_avg->get_result();
$data_avg = $result_avg->fetch_assoc();
$rata_rata_total = ($data_avg && $data_avg['rata_rata_total']) ? number_format($data_avg['rata_rata_total'], 2) : "0.00";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nilai Siswa - <?= htmlspecialchars($data_siswa['nama_siswa'] ?? 'Siswa'); ?> - Royal Ruby Dark Theme</title>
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

        /* PENGAMAN NAVBAR: Memastikan navbar aman, di atas elemen lain, dan tidak terganggu */
        .navbar {
            position: relative;
            z-index: 1050;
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
        }

        /* Card Rata-rata Nilai */
        .card-rata-rata {
            max-width: 400px;
            margin: 0 auto;
            background: rgba(26, 13, 13, 0.9);
            border: 1px solid rgba(212, 175, 55, 0.3) !important;
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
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
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-1 text-white">🏛️ Nilai Siswa</h2>
                <h4 class="fw-normal mb-2 text-white"><?= htmlspecialchars($data_siswa['nama_siswa'] ?? '-'); ?></h4>
                <p class="mb-0 text-muted">NIS: <strong class="text-white"><?= htmlspecialchars($data_siswa['nis'] ?? '-'); ?></strong></p>
                <p class="text-muted">Kelas: <strong class="text-white"><?= htmlspecialchars($data_siswa['kelas'] ?? '-'); ?></strong></p>
            </div>
            
            <hr class="ruby-hr mb-4">

            <!-- Card Rata-rata Nilai -->
            <div class="card card-rata-rata text-center p-3 mb-5">
                <div class="card-body">
                    <h5 class="card-title fw-normal mb-3 text-muted">Rata-rata Nilai Keseluruhan</h5>
                    <h1 class="display-3 fw-bold mb-0" style="color: #fce8b2; font-family: 'Cinzel', serif;"><?= $rata_rata_total; ?></h1>
                </div>
            </div>

            <!-- Card Daftar Nilai -->
            <div class="card border-0 bg-transparent">
                <div class="card-body p-0">
                    <h4 class="card-title fw-semibold mb-4" style="color: #fce8b2; font-family: 'Cinzel', serif;">Daftar Nilai Rapor</h4>

                    <!-- Fitur Tampilkan & Kolom Pencarian -->
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <div class="d-flex align-items-center">
                            <span class="me-2 text-muted small">Tampilkan</span>
                            <select class="form-select form-select-sm w-auto me-2">
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                            <span class="text-muted small">data per halaman</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="me-2 text-muted small">Cari:</span>
                            <input type="text" id="cari" class="form-control form-control-sm" placeholder="Cari mapel..." style="width: 180px;">
                        </div>
                    </div>

                    <!-- Card Pembungkus Tabel -->
                    <div class="table-responsive">
                        <table class="table table-ruby align-middle mb-4">
                            <thead class="text-center">
                                <tr>
                                    <th scope="col" style="width: 60px;">No</th>
                                    <th scope="col">Mata Pelajaran</th>
                                    <th scope="col">KKM</th>
                                    <th scope="col">Pengetahuan</th>
                                    <th scope="col">Keterampilan</th>
                                    <th scope="col">Rata-rata</th>
                                    <th scope="col">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                if ($result_nilai && mysqli_num_rows($result_nilai) > 0) {
                                    while ($row = mysqli_fetch_assoc($result_nilai)) {
                                        $rata_mapel = ($row['nilai_pengetahuan'] + $row['nilai_keterampilan']) / 2;
                                        
                                        // Ambil keterangan dari database, jika kosong tentukan otomatis berdasarkan nilai rata-rata
                                        $keterangan = trim($row['keterangan'] ?? '');
                                        if ($keterangan === '') {
                                            if ($rata_mapel >= 85) {
                                                $keterangan = "Sangat Baik";
                                            } elseif ($rata_mapel >= 75) {
                                                $keterangan = "Baik";
                                            } else {
                                                $keterangan = "Kurang";
                                            }
                                        }
                                        
                                        $ket_lower = strtolower($keterangan);
                                        
                                        // Menentukan gaya badge
                                        if (str_contains($ket_lower, 'sangat baik') || str_contains($ket_lower, 'baik')) {
                                            $badge_class = 'badge-ruby';
                                        } else {
                                            $badge_class = 'bg-secondary text-white';
                                        }
                                ?>
                                <tr>
                                    <td class="text-center" style="color: #5c3a3a !important;"><?= $no++; ?></td>
                                    <td class="fw-semibold" style="color: #2c1616 !important;"><?= htmlspecialchars($row['nama_mapel'] ?? '-'); ?></td>
                                    <td class="text-center" style="color: #2c1616 !important;"><?= htmlspecialchars($row['nilai_kkm'] ?? '0'); ?></td>
                                    <td class="text-center" style="color: #2c1616 !important;"><?= htmlspecialchars($row['nilai_pengetahuan'] ?? '0'); ?></td>
                                    <td class="text-center" style="color: #2c1616 !important;"><?= htmlspecialchars($row['nilai_keterampilan'] ?? '0'); ?></td>
                                    <td class="text-center fw-bold" style="color: #2c1616 !important;"><?= number_format($rata_mapel, 2); ?></td>
                                    <td class="text-center">
                                        <span class="badge <?= $badge_class; ?>">
                                            <?= htmlspecialchars($keterangan); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php 
                                    } 
                                } else {
                                ?>
                                    <tr>
                                      <td colspan="7" class="text-center text-muted py-4" style="background-color: rgba(245, 235, 235, 0.92); color: #2c1616 !important;">Belum ada data nilai untuk siswa ini.</td>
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

    <!-- Script JavaScript khusus untuk fitur Pencarian tabel -->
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