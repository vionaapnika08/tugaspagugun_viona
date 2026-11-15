<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/** @var mysqli $koneksi */
require_once('koneksi.php');

$sql = "SELECT mapel.*, guru.nama AS nama 
        FROM mapel 
        LEFT JOIN guru ON mapel.guru_id = guru.id 
        ORDER BY mapel.id DESC";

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
    <title>Data Mapel - Royal Amethyst Theme</title>
    <!-- Link CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama Tema Kerajaan Yunani (Nuansa Amethyst & Emas) */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #f8f5fa 0%, #efe7f3 50%, #e2d7e8 100%);
            background-attachment: fixed;
            color: #38293b;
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
        h1 {
            font-family: 'Cinzel', serif;
            color: #3d233e;
        }
        .text-muted {
            color: #7a6a7c !important;
        }

        /* Wrapper Kontainer Efek Kaca & Marmer Amethyst */
        .amethyst-container {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(184, 151, 66, 0.4); /* Garis emas perunggu */
            box-shadow: 0 12px 35px 0 rgba(61, 35, 62, 0.12);
            border-radius: 1.25rem;
            padding: 2.5rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        /* Tabel Styling Tema Royal Amethyst */
        .table-amethyst {
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            border-radius: 0.75rem;
            border: 1px solid rgba(184, 151, 66, 0.25);
        }

        .table-amethyst thead th {
            background: linear-gradient(135deg, #3d233e, #5c355e);
            color: #fce8b2; /* Teks emas muda */
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            padding: 14px 16px;
        }

        .table-amethyst tbody td {
            padding: 12px 16px;
            vertical-align: middle;
        }
        
        .table-amethyst tbody tr {
            transition: all 0.2s ease-in-out;
            border-bottom: 1px solid rgba(206, 187, 212, 0.3);
        }

        .table-amethyst tbody tr:hover {
            background-color: rgba(239, 231, 243, 0.6);
        }

        /* Tombol Aksi Khas Istana Amethyst */
        .btn-amethyst-warning {
            background-color: #fcf8ee;
            border: 1px solid #c5a059;
            color: #735312;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-amethyst-warning:hover {
            background-color: #f7eddc;
            color: #523b0c;
            transform: translateY(-1px);
        }

        .btn-amethyst-danger {
            background-color: #fadbd8;
            border: 1px solid #e74c3c;
            color: #78281f;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-amethyst-danger:hover {
            background-color: #f5b7b1;
            color: #512e2f;
            transform: translateY(-1px);
        }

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

        .greek-hr {
            border-color: #c5a059 !important;
            opacity: 0.3;
        }
    </style>
</head>
<body>

    <!-- Panggil Navbar -->
    <?php require_once('navbar.php'); ?>

    <div class="container amethyst-container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="fw-bold fs-2 m-0">🏛️ Data Mapel</h1>
                <p class="text-muted small m-0">Kelola daftar mata pelajaran .</p>
            </div>
            <a href="form_mapel.php" class="btn btn-amethyst-primary btn-sm shadow-sm px-3 py-2">
                + Tambah Mapel
            </a>
        </div>
        <hr class="greek-hr mb-4">

        <!-- Card Pembungkus Tabel Agar Lebih Rapi -->
        <div class="card border-0 bg-transparent">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-amethyst align-middle mb-0">
                      <thead class="text-center">
                        <tr>
                          <th scope="col" style="width: 10%;">No</th>
                          <th scope="col" style="width: 20%;">Kode Mapel</th>
                          <th scope="col" style="width: 30%;">Nama Mapel</th>
                          <th scope="col" style="width: 25%;">Nama Guru</th>
                          <th scope="col" style="width: 15%;">Aksi</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if (!empty($data)) {
                            $no = 1;
                            foreach ($data as $mapel) {
                        ?>
                          <tr>
                            <th scope="row" class="text-center text-secondary"><?php echo $no++; ?></th>
                            <td class="text-center"><code><?php echo htmlspecialchars($mapel['kode_mapel']); ?></code></td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($mapel['nama_mapel']); ?></td>
                            <td><?php echo !empty($mapel['nama']) ? htmlspecialchars($mapel['nama']) : '<span class="text-muted">- Belum ada guru -</span>'; ?></td>
                            <td class="text-center">
                              <a href="form_edit_mapel.php?id=<?php echo $mapel['id']; ?>" class="btn btn-amethyst-warning btn-sm px-2 py-1">Edit</a>
                              <a href="aksi_hapus_mapel.php?id=<?php echo $mapel['id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')" class="btn btn-amethyst-danger btn-sm px-2 py-1">Delete</a>
                            </td>
                          </tr>
                        <?php 
                            } 
                        } else {
                        ?>
                          <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada data mata pelajaran.</td>
                          </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                </div>
            </div>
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