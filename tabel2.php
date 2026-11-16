<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/** @var mysqli $koneksi */
require_once("koneksi.php");

// 1. Tangkap parameter pencarian, limit, dan halaman
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$halaman = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
if ($halaman < 1) $halaman = 1;
$mulai = ($halaman - 1) * $limit;

// 2. Buat kondisi WHERE jika ada pencarian
$where = "";
if (!empty($cari)) {
    $cari_esc = mysqli_real_escape_string($koneksi, $cari);
    $where = " WHERE username LIKE '%$cari_esc%' OR role LIKE '%$cari_esc%' OR created_at LIKE '%$cari_esc%'";
}

// 3. Hitung total data untuk pagination
$sql_count = "SELECT COUNT(*) AS total FROM users" . $where;
$result_count = mysqli_query($koneksi, $sql_count);
$row_count = mysqli_fetch_assoc($result_count);
$total_data = $row_count['total'] ?? 0;
$total_halaman = ceil($total_data / $limit);
if ($total_halaman < 1) $total_halaman = 1;
if ($halaman > $total_halaman) $halaman = $total_halaman;
$mulai = ($halaman - 1) * $limit;

// 4. Query utama dengan LIMIT dan OFFSET
$sql = "SELECT id, username, password, role, created_at FROM users" . $where . " ORDER BY id ASC LIMIT $mulai, $limit";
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
    <title>Data Keseluruhan - Royal Ruby Theme</title>
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama Tema Kerajaan (Nuansa Ruby & Emas) */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #fcf4f4 0%, #f7e6e6 50%, #edd3d3 100%);
            background-attachment: fixed;
            color: #3b2828;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR: Memastikan navbar aman dan tidak terganggu */
        .navbar {
            position: relative;
            z-index: 1050;
            background-color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* Judul dengan font ala Prasasti Yunani */
        h1 {
            font-family: 'Cinzel', serif;
            color: #5c1d1d;
        }
        .text-muted {
            color: #8a6e6e !important;
        }

        /* Card Kontainer dengan Efek Kaca & Marmer Ruby */
        .ruby-card-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.4); /* Sentuhan garis emas */
            box-shadow: 0 10px 30px 0 rgba(92, 29, 29, 0.12);
            border-radius: 1rem;
            padding: 2rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        /* Tabel Styling Tema Ruby */
        .table-ruby {
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            border-radius: 0.75rem;
            border: 1px solid rgba(212, 175, 55, 0.25);
        }

        .table-ruby thead th {
            background: linear-gradient(135deg, #5c1d1d, #8a2e2e);
            color: #fce8b2; /* Teks warna emas kuil */
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 12px 16px;
        }

        .table-ruby tbody td {
            padding: 12px 16px;
            vertical-align: middle;
        }
        
        .table-ruby tbody tr {
            transition: all 0.2s ease-in-out;
            border-bottom: 1px solid rgba(215, 180, 180, 0.3);
        }

        .table-ruby tbody tr:hover {
            background-color: rgba(247, 230, 230, 0.6);
        }

        /* Badge Custom Warna Ruby & Emas */
        .badge-ruby {
            background: linear-gradient(135deg, #d4af37, #aa820a);
            color: #fff;
            font-weight: 600;
            padding: 0.5em 0.8em;
            border-radius: 50rem;
        }

        /* Tombol Aksi Khas Istana Ruby */
        .btn-ruby-warning {
            background-color: #fef9e7;
            border: 1px solid #d4af37;
            color: #7d6608;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-ruby-warning:hover {
            background-color: #fcf3cf;
            color: #513e02;
            transform: translateY(-1px);
        }

        .btn-ruby-danger {
            background-color: #fadbd8;
            border: 1px solid #e74c3c;
            color: #78281f;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-ruby-danger:hover {
            background-color: #f5b7b1;
            color: #512e2f;
            transform: translateY(-1px);
        }

        /* Pagination Kustom */
        .page-link.active, .active > .page-link {
            background-color: #5c1d1d !important;
            border-color: #5c1d1d !important;
            color: #fce8b2 !important;
        }
        .page-link {
            color: #5c1d1d;
        }

        .ruby-hr {
            border-color: #d4af37 !important;
            opacity: 0.3;
        }
    </style>
</head>
<body>

    <!-- 1. Panggil Navbar -->
    <?php require_once("navbar.php"); ?>

    <!-- 2. Konten Utama -->
    <div class="container ruby-card-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="fw-bold fs-2 m-0">🏛️ Data Keseluruhan</h1>
            </div>
        </div>
        <hr class="ruby-hr mb-4">

        <!-- Form Filter: Tampilkan Data per Halaman & Pencarian -->
        <form method="GET" action="" class="row g-3 align-items-center mb-4">
            <div class="col-auto d-flex align-items-center">
                <label class="me-2 text-muted small">Tampilkan</label>
                <select name="limit" class="form-select form-select-sm" style="width: 75px;" onchange="this.form.submit()">
                    <option value="5" <?= ($limit == 5) ? 'selected' : ''; ?>>5</option>
                    <option value="10" <?= ($limit == 10) ? 'selected' : ''; ?>>10</option>
                    <option value="25" <?= ($limit == 25) ? 'selected' : ''; ?>>25</option>
                    <option value="50" <?= ($limit == 50) ? 'selected' : ''; ?>>50</option>
                    <option value="100" <?= ($limit == 100) ? 'selected' : ''; ?>>100</option>
                </select>
                <span class="ms-2 text-muted small">data per halaman</span>
            </div>
            
            <div class="col-auto ms-auto">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="cari" class="form-control border-start-0" placeholder="Cari username/role..." value="<?= htmlspecialchars($cari); ?>">
                    <button class="btn btn-outline-secondary btn-sm" type="submit">Cari</button>
                    <?php if (!empty($cari)): ?>
                        <a href="?" class="btn btn-outline-danger btn-sm">Reset</a>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <div class="card border-0 bg-transparent">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-ruby align-middle mb-0">
                        <thead class="text-center">
                            <tr>
                                <th scope="col" style="width: 5%;">No</th>
                                <th scope="col" style="width: 20%;">Username</th>
                                <th scope="col" style="width: 25%;">Password</th>
                                <th scope="col" style="width: 15%;">Role</th>
                                <th scope="col" style="width: 20%;">Created At</th>
                                <th scope="col" style="width: 15%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($data)) {
                                $no = $mulai + 1;
                                foreach ($data as $user) {
                            ?>
                            <tr>
                                <th scope="row" class="text-center text-secondary"><?php echo $no++; ?></th>
                                <td class="fw-semibold text-dark"><?php echo htmlspecialchars($user['username']); ?></td>
                                <td class="text-danger"><code><?php echo htmlspecialchars($user['password']); ?></code></td>
                                <td class="text-center">
                                    <span class="badge badge-ruby text-uppercase"><?php echo htmlspecialchars($user['role']); ?></span>
                                </td>
                                <td class="text-muted small"><?php echo htmlspecialchars($user['created_at']); ?></td>
                                <td class="text-center">
                                    <a href="form_edit.php?id=<?php echo $user['id']; ?>" class="btn btn-ruby-warning btn-sm px-2 py-1">Edit</a>
                                    <a href="aksi_delete.php?id=<?php echo $user['id']; ?>" class="btn btn-ruby-danger btn-sm px-2 py-1" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Delete</a>
                                </td>
                            </tr>
                            <?php 
                                } 
                            } else {
                            ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data ✨</td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination / Navigasi Halaman di Bawah Tabel -->
                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                    <div class="text-muted small">
                        Menampilkan halaman <?= $halaman; ?> dari <?= $total_halaman; ?> (Total: <?= $total_data; ?> data)
                    </div>
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <!-- Tombol Sebelumnya -->
                            <li class="page-item <?= ($halaman <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?halaman=<?= $halaman - 1; ?>&limit=<?= $limit; ?>&cari=<?= urlencode($cari); ?>">Sebelumnya</a>
                            </li>
                            
                            <!-- Tombol Nomor Halaman -->
                            <?php for($i = 1; $i <= $total_halaman; $i++): ?>
                                <li class="page-item <?= ($halaman == $i) ? 'active' : ''; ?>">
                                    <a class="page-link" href="?halaman=<?= $i; ?>&limit=<?= $limit; ?>&cari=<?= urlencode($cari); ?>"><?= $i; ?></a>
                                </li>
                            <?php endfor; ?>

                            <!-- Tombol Selanjutnya -->
                            <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?halaman=<?= $halaman + 1; ?>&limit=<?= $limit; ?>&cari=<?= urlencode($cari); ?>">Selanjutnya</a>
                            </li>
                        </ul>
                    </nav>
                </div>

            </div>
        </div>
    </div>

    <!-- 3. Panggil footer.php SAJA (Tanpa tag penutup duplikat di bawahnya) -->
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