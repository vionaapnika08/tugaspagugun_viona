<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/** @var mysqli $koneksi */
require_once("koneksi.php");

$sql = "SELECT id, username, password, role, created_at FROM users ORDER BY id ASC";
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
                                $no = 1;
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