<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Panggil koneksi database terlebih dahulu
require_once('koneksi.php');

/** @var mysqli $koneksi */

// Query database
$sql = "SELECT users.*, 
        COALESCE(siswa.nama_siswa, guru.nama) AS nama 
        FROM users 
        LEFT JOIN siswa ON users.id = siswa.user_id 
        LEFT JOIN guru ON users.id = guru.user_id 
        ORDER BY users.id DESC";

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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User / Siswa - Greek Pantheon Theme</title>
    <!-- Link CSS Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama Tema Kerajaan Yunani Kuno */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #f4f7f6 0%, #e2ebf0 50%, #d5e1ed 100%);
            background-attachment: fixed;
            color: #2c3e50;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR: Memastikan navbar tidak terpengaruh style global */
        .navbar {
            position: relative;
            z-index: 1050;
            background-color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* Judul dengan font ala Prasasti Yunani */
        h1 {
            font-family: 'Cinzel', serif;
            color: #1b365d;
        }
        .text-muted {
            color: #7f8c8d !important;
        }

        /* Wrapper khusus untuk konten agar aman dari konflik grid */
        .greek-page-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.4); /* Sentuhan garis emas pualam */
            box-shadow: 0 10px 30px 0 rgba(27, 54, 93, 0.12);
            border-radius: 1rem;
            padding: 2rem;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        /* Tabel Styling Tema Yunani */
        .table-greek {
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            border-radius: 0.75rem;
        }

        .table-greek thead th {
            background: linear-gradient(135deg, #1b365d, #2980b9);
            color: #f1c40f; /* Teks warna emas kuil */
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 12px 16px;
        }

        .table-greek tbody td {
            padding: 12px 16px;
        }
        
        .table-greek tbody tr {
            transition: all 0.2s ease-in-out;
            border-bottom: 1px solid rgba(41, 128, 185, 0.15);
        }

        .table-greek tbody tr:hover {
            background-color: rgba(226, 235, 240, 0.6);
        }

        /* Badge Custom Warna Biru Aegean & Emas */
        .badge-greek {
            background: linear-gradient(135deg, #f39c12, #d35400);
            color: #fff;
            font-weight: 600;
            padding: 0.5em 0.8em;
            border-radius: 50rem;
        }

        /* Tombol Aksi Khas Kerajaan */
        .btn-greek-warning {
            background-color: #fef9e7;
            border: 1px solid #f1c40f;
            color: #7d6608;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-greek-warning:hover {
            background-color: #fcf3cf;
            color: #513e02;
            transform: translateY(-1px);
        }

        .btn-greek-danger {
            background-color: #fadbd8;
            border: 1px solid #e74c3c;
            color: #78281f;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-greek-danger:hover {
            background-color: #f5b7b1;
            color: #512e2f;
            transform: translateY(-1px);
        }

        /* Garis Pembatas */
        .greek-hr {
            border-color: #2980b9 !important;
            opacity: 0.3;
        }
    </style>
</head>
<body>

    <!-- 1. Panggil navbar di dalam body -->
    <?php require_once('navbar.php'); ?>

    <!-- TAMPILAN HALAMAN UTAMA -->
    <div class="container">
        <div class="greek-page-container">

            <!-- Judul Halaman -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="fw-bold fs-2 m-0">🏛️ Data User / Siswa</h1>

                </div>
            </div>
            <hr class="greek-hr mb-4">

            <!-- Card Pembungkus Tabel Agar Lebih Rapi -->
            <div class="card border-0 bg-transparent">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-greek align-middle mb-0">
                            <thead class="text-center">
                                <tr>
                                  <th scope="col" style="width: 10%;">No</th>
                                  <th scope="col" style="width: 25%;">Username</th>
                                  <th scope="col" style="width: 20%;">Role</th>
                                  <th scope="col" style="width: 30%;">Nama</th>
                                  <th scope="col" style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($data)) {
                                    $no = 1;
                                    foreach ($data as $user) {
                                ?>
                                  <tr>
                                    <th scope="row" class="text-center text-secondary"><?php echo $no++; ?></th>
                                    <td class="fw-semibold text-dark"><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td class="text-center">
                                        <span class="badge badge-greek text-uppercase"><?php echo htmlspecialchars($user['role']); ?></span>
                                    </td>
                                    <td><?php echo !empty($user['nama']) ? htmlspecialchars($user['nama']) : '<span class="text-muted">- Tidak ada nama -</span>'; ?></td>
                                    <td class="text-center">
                                      <!-- Link Edit -->
                                      <a href="form_edit.php?id=<?php echo $user["id"]; ?>&role=<?php echo $user['role']; ?>" class="btn btn-greek-warning btn-sm px-2 py-1">Edit</a>
                                      
                                      <!-- Link Delete -->
                                      <a href="aksi_delete.php?id=<?php echo $user["id"]; ?>&role=<?php echo $user['role']; ?>" class="btn btn-greek-danger btn-sm px-2 py-1" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Delete</a>
                                    </td>
                                  </tr>
                                <?php 
                                    } 
                                } else {
                                ?>
                                  <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Tidak ada data .</td>
                                  </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Panggil footer (Tanpa menulis tag </body></html> manual lagi di bawahnya) -->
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