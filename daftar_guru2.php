<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/** @var mysqli $koneksi */
require_once('koneksi.php');

// Query SQL: Mengambil guru_id sebagai 'guru_id' agar merujuk tepat ke baris tabel guru
$sql = "SELECT users.id AS user_id, users.username, users.role, guru.id AS guru_id, guru.nip, guru.nama AS nama, mapel.nama_mapel 
        FROM guru 
        JOIN users ON guru.user_id = users.id 
        LEFT JOIN mapel ON guru.id = mapel.guru_id
        WHERE users.role ='guru'
        ORDER BY guru.nama ASC";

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
    <title>Data Guru & Mapel</title>
    <!-- Bootstrap CSS 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama Tema Kerajaan (Nuansa Amethyst / Ungu Elegan & Emas) */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #f7f5fa 0%, #ede7f2 50%, #dfd3e8 100%);
            background-attachment: fixed;
            color: #2e2638;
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
            color: #4a2c59;
        }
        .text-muted {
            color: #7d6b8c !important;
        }

        .amethyst-card-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.4);
            box-shadow: 0 10px 30px 0 rgba(74, 44, 89, 0.12);
            border-radius: 1rem;
            padding: 2.5rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        .amethyst-card-container .form-control, 
        .amethyst-card-container .form-select {
            border: 1px solid #b39dbb;
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(255, 255, 255, 0.9);
        }
        .amethyst-card-container .form-control:focus, 
        .amethyst-card-container .form-select:focus {
            border-color: #4a2c59;
            box-shadow: 0 0 0 0.25rem rgba(74, 44, 89, 0.15);
        }

        .table-amethyst {
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            border-radius: 0.75rem;
            border: 1px solid rgba(212, 175, 55, 0.25);
        }

        .table-amethyst thead th {
            background: linear-gradient(135deg, #4a2c59, #68427a);
            color: #fce8b2;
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
            border-bottom: 1px solid rgba(179, 157, 187, 0.25);
        }

        .table-amethyst tbody tr:hover {
            background-color: rgba(237, 231, 242, 0.6);
        }

        .badge-amethyst {
            background: linear-gradient(135deg, #4a2c59, #68427a);
            color: #fce8b2;
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 50rem;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        .badge-mapel-amethyst {
            background-color: #ede7f2;
            color: #4a2c59;
            font-weight: 600;
            padding: 0.4em 0.7em;
            border-radius: 0.4rem;
            border: 1px solid rgba(179, 157, 187, 0.4);
        }

        .btn-amethyst-warning {
            background-color: #fcf6eb;
            border: 1px solid #d4af37;
            color: #634000;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-amethyst-warning:hover {
            background-color: #f6ebd0;
            color: #432a00;
            transform: translateY(-1px);
        }

        .btn-amethyst-danger {
            background-color: #fce8e8;
            border: 1px solid #e74c3c;
            color: #78281f;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-amethyst-danger:hover {
            background-color: #f5d0d0;
            color: #512e2f;
            transform: translateY(-1px);
        }

        .pagination .page-item .page-link {
            color: #4a2c59;
            border-color: #b39dbb;
        }
        .pagination .page-item.active .page-link {
            background-color: #4a2c59;
            border-color: #d4af37;
            color: #fce8b2;
        }

        .amethyst-hr {
            border-color: #d4af37 !important;
            opacity: 0.3;
        }
    </style>
</head>
<body>


    <?php 
    if (file_exists('navbar.php')) {
        require_once('navbar.php'); 
    }
    ?>

    <div class="container my-4">
        <div class="amethyst-card-container">

            <div class="text-center mb-3">
                <h1 class="fw-bold fs-2 m-0">🏛️ Daftar Guru & Mata Pelajaran</h1>
                <p class="text-muted small m-0 mt-1">Kelola data akun, profil guru, dan pengampu mata pelajaran.</p>
            </div>
            
            <hr class="amethyst-hr mb-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small">Tampilkan</span>
                    <select class="form-select form-select-sm" style="width: 80px;">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                    <span class="text-muted small">data per halaman</span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <label for="cari" class="form-label text-muted small m-0">Cari:</label>
                    <input type="text" id="cari" class="form-control form-control-sm" style="width: 200px;" placeholder="Cari nama/mapel...">
                </div>
            </div>

            <div class="card border-0 bg-transparent">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-amethyst align-middle mb-0">
                            <thead class="text-center">
                                <tr>
                                    <th scope="col" style="width: 6%;">No</th>
                                    <th scope="col" style="width: 18%;">Username</th>
                                    <th scope="col" style="width: 15%;">Role</th>
                                    <th scope="col" style="width: 23%;">Nama Guru</th>
                                    <th scope="col" style="width: 23%;">Mapel</th>
                                    <th scope="col" style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($data)) {
                                    $no = 1;
                                    foreach ($data as $row) {
                                ?>
                                    <tr>
                                       <th scope="row" class="text-center text-secondary"><?php echo $no++; ?></th>
                                       <td class="text-center fw-semibold text-dark"><?php echo htmlspecialchars($row['username']); ?></td>
                                       <td class="text-center">
                                           <span class="badge badge-amethyst text-uppercase">
                                               <?php echo htmlspecialchars($row['role']); ?>
                                           </span>
                                       </td>
                                       <td class="fw-semibold text-dark"><?php echo htmlspecialchars($row['nama']); ?></td>
                                       <td class="text-center">
                                           <?php if (!empty($row['nama_mapel'])): ?>
                                               <span class="badge badge-mapel-amethyst"><?php echo htmlspecialchars($row['nama_mapel']); ?></span>
                                           <?php else: ?>
                                               <span class="text-muted small">- Tidak ada mapel -</span>
                                           <?php endif; ?>
                                       </td>
                                       <td class="text-center">
                                           <!-- Menggunakan guru_id agar data yang dikirim ke form edit tepat sasaran -->
                                           <a href="form_edit_guru.php?id=<?php echo $row["guru_id"]; ?>" class="btn btn-amethyst-warning btn-sm px-2 py-1">Edit</a>
                                           
                                           <a href="aksi_delete_guru.php?id=<?php echo $row["guru_id"]; ?>&role=<?= $row['role']; ?>" class="btn btn-amethyst-danger btn-sm px-2 py-1" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Delete</a>
                                       </td>
                                    </tr>
                                <?php 
                                    } 
                                } else {
                                ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Tidak ada data relasi guru dan mapel.</td>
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

    <script>
    document.querySelector('select.form-select-sm').addEventListener('change', function() {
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