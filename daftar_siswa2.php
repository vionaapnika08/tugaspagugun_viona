<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/** @var mysqli $koneksi */
require_once('koneksi.php');

// PENTING: Ambil siswa.id sebagai id_siswa agar merujuk ke tabel siswa yang tepat
$sql = "SELECT siswa.id AS id_siswa, users.id AS id_user, users.username, users.role, siswa.nama_siswa, siswa.kelas 
        FROM siswa 
        JOIN users ON siswa.user_id = users.id 
        WHERE users.role = 'siswa'";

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
    <title>Data Siswa</title>
    <!-- Bootstrap CSS 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #f5f5f7 0%, #e5e5ea 50%, #d1d1d6 100%);
            background-attachment: fixed;
            color: #1c1c1e;
            min-height: 100vh;
        }
        .navbar {
            position: relative;
            z-index: 1050;
            background-color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        h1 {
            font-family: 'Cinzel', serif;
            color: #111113;
        }
        .text-muted {
            color: #636366 !important;
        }
        .onyx-card-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.4);
            box-shadow: 0 10px 30px 0 rgba(17, 17, 19, 0.12);
            border-radius: 1rem;
            padding: 2.5rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }
        .table-onyx {
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            border-radius: 0.75rem;
            border: 1px solid rgba(212, 175, 55, 0.25);
        }
        .table-onyx thead th {
            background: linear-gradient(135deg, #111113, #2c2c2e);
            color: #fce8b2;
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 14px 16px;
        }
        .table-onyx tbody td {
            padding: 12px 16px;
            vertical-align: middle;
        }
        .table-onyx tbody tr {
            transition: all 0.2s ease-in-out;
            border-bottom: 1px solid rgba(197, 197, 198, 0.3);
        }
        .table-onyx tbody tr:hover {
            background-color: rgba(229, 229, 234, 0.6);
        }
        .badge-onyx {
            background: linear-gradient(135deg, #111113, #2c2c2e);
            color: #fce8b2;
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 50rem;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }
        .badge-kelas {
            background-color: #e5e5ea;
            color: #1c1c1e;
            font-weight: 600;
            padding: 0.4em 0.7em;
            border-radius: 0.4rem;
        }
        .btn-onyx-warning {
            background-color: #fef9e7;
            border: 1px solid #d4af37;
            color: #7d6608;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-onyx-warning:hover {
            background-color: #fcf3cf;
            color: #513e02;
            transform: translateY(-1px);
        }
        .btn-onyx-danger {
            background-color: #fadbd8;
            border: 1px solid #e74c3c;
            color: #78281f;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-onyx-danger:hover {
            background-color: #f5b7b1;
            color: #512e2f;
            transform: translateY(-1px);
        }
        .onyx-hr {
            border-color: #d4af37 !important;
            opacity: 0.3;
        }
    </style>
</head>
<body>

    <!-- Memanggil Navbar -->
    <?php 
    if (file_exists('navbar.php')) {
        require_once('navbar.php'); 
    }
    ?>

    <!-- TAMPILAN HALAMAN UTAMA -->
    <div class="container my-4">
        <div class="onyx-card-container">

            <div class="text-center mb-3">
                <h1 class="fw-bold fs-2 m-0">🏛️ Daftar Siswa</h1>
            </div>
            
            <hr class="onyx-hr mb-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small">Tampilkan</span>
                    <select class="form-select form-select-sm" style="width: 80px;">
                        <option value="5">5</option>
                        <option value="10" selected>10</option>
                        <option value="15">15</option>
                    </select>
                    <span class="text-muted small">data per halaman</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <label for="cari" class="form-label text-muted small m-0">Cari:</label>
                    <input type="text" id="cari" class="form-control form-control-sm" placeholder="Ketik nama..." style="width: 200px;">
                </div>
            </div>

            <div class="card border-0 bg-transparent">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-onyx align-middle mb-0">
                            <thead class="text-center">
                                <tr>
                                    <th scope="col" style="width: 8%;">No</th>
                                    <th scope="col" style="width: 22%;">Username</th>
                                    <th scope="col" style="width: 15%;">Role</th>
                                    <th scope="col" style="width: 25%;">Nama</th>
                                    <th scope="col" style="width: 15%;">Kelas</th>
                                    <th scope="col" style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($data)) {
                                    $no = 1;
                                    foreach ($data as $siswa) {
                                ?>
                                    <tr>
                                       <th scope="row" class="text-center text-secondary"><?php echo $no++; ?></th>
                                       <td class="text-center fw-semibold text-dark"><?php echo htmlspecialchars($siswa['username']); ?></td>
                                       <td class="text-center">
                                           <span class="badge badge-onyx text-uppercase">
                                               <?php echo htmlspecialchars($siswa['role']); ?>
                                           </span>
                                       </td>
                                       <td class="fw-semibold text-dark"><?php echo htmlspecialchars($siswa['nama_siswa']); ?></td>
                                       <td class="text-center"><span class="badge badge-kelas"><?php echo htmlspecialchars($siswa['kelas']); ?></span></td>
                                       <td class="text-center">
                                           <!-- PERBAIKAN DI SINI: Menambahkan ?id=id_siswa agar form edit bisa menangkap data -->
                                           <a href="form_edit_siswa.php?id=<?php echo $siswa['id_siswa']; ?>" class="btn btn-onyx-warning btn-sm px-2 py-1">Edit</a>
                                           
                                           <a href="aksi_delete_siswa.php?id=<?php echo $siswa["id_siswa"]; ?>" class="btn btn-onyx-danger btn-sm px-2 py-1" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Delete</a>
                                       </td>
                                    </tr>
                                <?php 
                                    } 
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Tidak ada data siswa.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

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