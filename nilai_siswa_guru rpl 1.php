<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/** @var mysqli $koneksi */
require_once('koneksi.php');

// 1. Ambil ID Guru yang sedang login dari session
$guru_id_login = $_SESSION['guru_id'] ?? 0;

// 2. Ambil parameter kelas dan mapel dari URL (GET)
$kelas_filter = $_GET['kelas'] ?? '';
$mapel_id_filter = $_GET['mapel_id'] ?? 0;

// 3. Ambil data mapel & validasi apakah mapel tersebut benar-benar diajar oleh guru yang login
$stmt_mapel = $koneksi->prepare("SELECT mapel.id AS mapel_id, mapel.nama_mapel 
                                 FROM mengajar 
                                 JOIN mapel ON mapel.id = mengajar.mapel_id 
                                 WHERE mengajar.guru_id = ? AND mapel.id = ? LIMIT 1");
$stmt_mapel->bind_param("ii", $guru_id_login, $mapel_id_filter);
$stmt_mapel->execute();
$data_mapel = $stmt_mapel->get_result()->fetch_assoc();

// Jika guru tidak mengajar mapel tersebut atau parameter kosong, ambil mapel pertama yang diampunya
if (!$data_mapel) {
    $stmt_default = $koneksi->prepare("SELECT mapel.id AS mapel_id, mapel.nama_mapel 
                                     FROM mengajar 
                                     JOIN mapel ON mapel.id = mengajar.mapel_id 
                                     WHERE mengajar.guru_id = ? LIMIT 1");
    $stmt_default->bind_param("i", $guru_id_login);
    $stmt_default->execute();
    $data_mapel = $stmt_default->get_result()->fetch_assoc();
}

$mapel_id   = $data_mapel['mapel_id'] ?? 0;
$mapel_filter = $data_mapel['nama_mapel'] ?? 'Belum Ada Mapel';

// 4. Query SQL menggunakan LEFT JOIN agar SEMUA siswa di kelas tersebut tampil sesuai mapel yang dipilih
$data = [];
if ($mapel_id > 0 && !empty($kelas_filter)) {
    $sql = "SELECT siswa.id AS siswa_id, siswa.nama_siswa, siswa.kelas, 
                   nilai_rapor.id AS nilai_id, 
                   nilai_rapor.nilai_kkm, 
                   nilai_rapor.nilai_pengetahuan, 
                   nilai_rapor.nilai_keterampilan, 
                   nilai_rapor.keterangan
            FROM siswa
            LEFT JOIN nilai_rapor ON siswa.id = nilai_rapor.siswa_id AND nilai_rapor.mapel_id = ?
            WHERE siswa.kelas = ?
            ORDER BY siswa.nama_siswa ASC";

    $stmt_siswa = $koneksi->prepare($sql);
    $stmt_siswa->bind_param("is", $mapel_id, $kelas_filter);
    $stmt_siswa->execute();
    $hasil = $stmt_siswa->get_result();

    if ($hasil && mysqli_num_rows($hasil) > 0) {
        while($row = mysqli_fetch_assoc($hasil)){
            // Hitung Nilai Akhir otomatis jika nilainya ada
            if ($row['nilai_pengetahuan'] !== null && $row['nilai_keterampilan'] !== null) {
                $row['nilai_akhirs'] = round(($row['nilai_pengetahuan'] + $row['nilai_keterampilan']) / 2);
            } else {
                $row['nilai_akhirs'] = null;
            }
            $data[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Nilai Siswa - Royal Sapphire Theme</title>
    <!-- Bootstrap CSS 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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

        .navbar {
            position: relative;
            z-index: 1050;
            background-color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        h2 {
            font-family: 'Cinzel', serif;
            color: #102a43;
        }
        .text-muted {
            color: #627d98 !important;
        }

        .sapphire-card-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.35);
            box-shadow: 0 10px 30px 0 rgba(16, 42, 67, 0.1);
            border-radius: 1rem;
            padding: 2.5rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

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

        .table-sapphire {
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            border-radius: 0.75rem;
            border: 1px solid rgba(212, 175, 55, 0.25);
        }

        .table-sapphire thead th {
            background: linear-gradient(135deg, #102a43, #243b53);
            color: #fef3c7;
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

        .btn-sapphire-warning {
            background-color: #fef3c7;
            border: 1px solid #d4af37;
            color: #78350f;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-sapphire-warning:hover {
            background-color: #fde68a;
            color: #451a03;
            transform: translateY(-1px);
        }

        .btn-sapphire-danger {
            background-color: #fee2e2;
            border: 1px solid #ef4444;
            color: #991b1b;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-sapphire-danger:hover {
            background-color: #fecaca;
            color: #7f1d1d;
            transform: translateY(-1px);
        }

        .badge-sapphire {
            background: linear-gradient(135deg, #102a43, #243b53);
            color: #fef3c7;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        .sapphire-hr {
            border-color: #9fb3c8 !important;
            opacity: 0.25;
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
        <div class="sapphire-card-container">

            <div class="text-center mb-3">
                <h2 class="fw-bold fs-2 m-0">🏛️ Daftar Nilai Siswa</h2>
                <p class="text-muted small m-0 mt-1">
                    Kelas: <span class="fw-semibold text-dark"><?= htmlspecialchars($kelas_filter ?: '-'); ?></span> 
                    &nbsp;|&nbsp; 
                    Mata Pelajaran: <span class="fw-semibold text-dark"><?= htmlspecialchars($mapel_filter); ?></span>
                </p>
            </div>

            <hr class="sapphire-hr mb-4">

            <div class="row align-items-center mb-3">
                <div class="col-md-6 d-flex align-items-center gap-2">
                    <span class="text-muted small">Tampilkan</span>
                    <select id="limitSelect" class="form-select form-select-sm" style="width: 80px;">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                    <span class="text-muted small">data per halaman</span>
                </div>
                <div class="col-md-6 d-flex justify-content-md-end align-items-center gap-2 mt-2 mt-md-0">
                    <label for="cari" class="form-label m-0 text-muted small">Cari:</label>
                    <input type="text" id="cari" class="form-control form-control-sm" style="max-width: 200px;" placeholder="Cari nama siswa...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sapphire align-middle mb-0">
                  <thead>
                    <tr class="text-center">
                      <th style="width: 6%;">No ↕</th>
                      <th style="width: 22%;">Nama Siswa ↕</th>
                      <th style="width: 10%;">KKM ↕</th>
                      <th style="width: 12%;">Pengetahuan ↕</th>
                      <th style="width: 12%;">Keterampilan ↕</th>
                      <th style="width: 12%;">Nilai Akhir ↕</th>
                      <th style="width: 14%;">Keterangan ↕</th>
                      <th style="width: 12%;">Aksi ↕</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    if (!empty($data)) {
                        $no = 1;
                        foreach ($data as $row) {
                            $sudah_dinilai = !empty($row['nilai_id']);
                    ?>
                      <tr>
                        <td class="text-center fw-bold text-secondary"><?php echo $no++; ?></td>
                        <td class="fw-semibold text-dark"><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                        <td class="text-center text-dark"><?php echo $sudah_dinilai ? htmlspecialchars($row['nilai_kkm']) : '-'; ?></td>
                        <td class="text-center">
                            <?php if ($sudah_dinilai): ?>
                                <span class="badge badge-sapphire px-3 py-2"><?php echo htmlspecialchars($row['nilai_pengetahuan']); ?></span>
                            <?php else: ?>
                                <span class="text-muted small">Belum ada</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($sudah_dinilai): ?>
                                <span class="badge badge-sapphire px-3 py-2"><?php echo htmlspecialchars($row['nilai_keterampilan']); ?></span>
                            <?php else: ?>
                                <span class="text-muted small">Belum ada</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($sudah_dinilai): ?>
                                <span class="badge bg-success px-3 py-2"><?php echo htmlspecialchars($row['nilai_akhirs']); ?></span>
                            <?php else: ?>
                                <span class="text-muted small">Belum ada</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center text-dark"><?php echo $sudah_dinilai ? htmlspecialchars($row['keterangan'] ?? '-') : '-'; ?></td>
                        <td class="text-center">
                          <?php if ($sudah_dinilai): ?>
                              <a href="form_edit_nilai.php?id=<?= $row['nilai_id']; ?>" class="btn btn-sapphire-warning btn-sm px-2 py-1 fw-semibold">Edit</a>
                              <a href="aksi_hapus_nilai.php?id=<?= $row['nilai_id']; ?>" onclick="return confirm('Yakin ingin menghapus nilai ini?')" class="btn btn-sapphire-danger btn-sm px-2 py-1 fw-semibold">Hapus</a>
                          <?php else: ?>
                              <a href="form_tambah_nilai.php?siswa_id=<?= $row['siswa_id']; ?>&mapel_id=<?= $mapel_id; ?>" class="btn btn-sapphire-primary btn-sm px-3 py-1">Tambah</a>
                          <?php endif; ?>
                        </td>
                      </tr>
                    <?php 
                        } 
                    } else {
                    ?>
                      <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada data siswa untuk kelas ini.</td>
                      </tr>
                    <?php } ?>
                  </tbody>
                </table>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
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