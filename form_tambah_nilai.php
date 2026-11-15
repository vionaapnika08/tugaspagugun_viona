<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once('koneksi.php');

// 1. Ambil data guru yang sedang aktif login dari Session
$guru_id_login   = $_SESSION['guru_id'] ?? 0;
$nama_guru_login = $_SESSION['nama_guru'] ?? $_SESSION['username'] ?? 'Guru Pengajar';

// 2. Ambil mapel yang diampu oleh guru yang sedang login berdasarkan relasi database (tabel mengajar/mapel)
// Sesuaikan nama kolom tabel dengan struktur database Anda (misal: tabel mengajar menghubungkan guru_id dan mapel_id)
$query_mapel_guru = "SELECT mapel.id, mapel.nama_mapel 
                     FROM mengajar 
                     JOIN mapel ON mapel.id = mengajar.mapel_id 
                     WHERE mengajar.guru_id = ?";
$stmt_m = $koneksi->prepare($query_mapel_guru);
$stmt_m->bind_param("i", $guru_id_login);
$stmt_m->execute();
$result_m = $stmt_m->get_result();
$data_mapel_guru = $result_m->fetch_assoc();

// Simpan ID dan Nama Mapel yang menjadi hak akses guru tersebut
$mapel_id   = $data_mapel_guru['id'] ?? 0;
$nama_mapel = $data_mapel_guru['nama_mapel'] ?? 'Belum ada mapel ditugaskan';

// 3. Tangkap ID siswa yang dikirim dari URL saat tombol tambah diklik pada tabel
$siswa_id = $_GET['siswa_id'] ?? 0;

// 4. Ambil data siswa spesifik
$stmt_siswa = $koneksi->prepare("SELECT nama_siswa, kelas FROM siswa WHERE id = ?");
$stmt_siswa->bind_param("i", $siswa_id);
$stmt_siswa->execute();
$data_siswa = $stmt_siswa->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Tambah Nilai Siswa - Royal Sapphire Theme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Quicksand', sans-serif; background: linear-gradient(135deg, #f2f6fc 0%, #e3edf7 50%, #d1e2f3 100%); background-attachment: fixed; color: #243447; min-height: 100vh; }
        .navbar { position: relative; z-index: 1050; background-color: #ffffff !important; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); }
        h5 { font-family: 'Cinzel', serif; color: #102a43; }
        .text-secondary, .text-muted { color: #627d98 !important; }
        .sapphire-card-container { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(12px); border: 1px solid rgba(212, 175, 55, 0.35); box-shadow: 0 10px 30px 0 rgba(16, 42, 67, 0.1); border-radius: 1rem; padding: 2.5rem !important; }
        .form-control { border: 1px solid #9fb3c8; border-radius: 0.5rem; background-color: rgba(255, 255, 255, 0.9); }
        .form-control:focus { border-color: #102a43; box-shadow: 0 0 0 0.25rem rgba(16, 42, 67, 0.15); }
        .form-label { color: #102a43; font-weight: 600; }
        .btn-sapphire-primary { background: linear-gradient(135deg, #102a43, #243b53); border: 1px solid #d4af37; color: #fef3c7; font-weight: 600; border-radius: 0.5rem; }
        .btn-sapphire-secondary { background-color: #f0f4f8; border: 1px solid #9fb3c8; color: #334e68; font-weight: 600; border-radius: 0.5rem; }
        .sapphire-hr { border-color: #9fb3c8 !important; opacity: 0.25; }
    </style>
</head>
<body>

    <?php if (file_exists('navbar.php')) { require_once('navbar.php'); } ?>

    <div class="container my-5">
        <div class="card sapphire-card-container mx-auto border-0" style="max-width: 700px;">
            <div class="card-header bg-transparent py-3 border-0 text-center">
                <h5 class="card-title m-0 fw-bold">🏛️ Form Tambah Nilai Siswa</h5>
                <p class="text-secondary small m-0 mt-1">Pengajar Aktif: <span class="fw-semibold text-dark"><?= htmlspecialchars($nama_guru_login); ?></span></p>
            </div>
            
            <hr class="sapphire-hr my-2 mb-4">

            <div class="card-body p-0">
                <form action="aksi_tambah_nilai.php" method="POST">
                    
                    <!-- Kirim ID Siswa dan ID Mapel secara tersembunyi (hidden) -->
                    <input type="hidden" name="siswa_id" value="<?= htmlspecialchars($siswa_id); ?>">
                    <input type="hidden" name="mapel_id" value="<?= htmlspecialchars($mapel_id); ?>">

                    <!-- Nama Siswa & Kelas (Terkunci otomatis dari baris yang diklik) -->
                    <div class="mb-3">
                        <label class="form-label small">Siswa & Kelas</label>
                        <input type="text" class="form-control bg-light text-dark fw-semibold" value="<?= htmlspecialchars(($data_siswa['nama_siswa'] ?? 'Siswa tidak ditemukan') . ' (Kelas: ' . ($data_siswa['kelas'] ?? '-') . ')'); ?>" readonly>
                    </div>

                    <!-- Mata Pelajaran (Otomatis terkunci sesuai mapel guru yang sedang login) -->
                    <div class="mb-3">
                        <label class="form-label small">Mata Pelajaran (Sesuai Pengampu)</label>
                        <input type="text" class="form-control bg-light text-dark fw-semibold" value="<?= htmlspecialchars($nama_mapel); ?>" readonly>
                    </div>

                    <!-- KKM -->
                    <div class="mb-3">
                        <label for="nilai_kkm" class="form-label small">KKM</label>
                        <input type="number" name="nilai_kkm" id="nilai_kkm" class="form-control" value="75" required>
                    </div>

                    <!-- Nilai Pengetahuan -->
                    <div class="mb-3">
                        <label for="nilai_pengetahuan" class="form-label small">Nilai Pengetahuan</label>
                        <input type="number" name="nilai_pengetahuan" id="nilai_pengetahuan" class="form-control" placeholder="Masukkan nilai..." required>
                    </div>

                    <!-- Nilai Keterampilan -->
                    <div class="mb-3">
                        <label for="nilai_keterampilan" class="form-label small">Nilai Keterampilan</label>
                        <input type="number" name="nilai_keterampilan" id="nilai_keterampilan" class="form-control" placeholder="Masukkan nilai..." required>
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-4">
                        <label for="keterangan" class="form-label small">Keterangan</label>
                        <input type="text" name="keterangan" id="keterangan" class="form-control" placeholder="Contoh: Sangat Baik / -">
                    </div>

                    <!-- Tombol -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <?php $kelas_asal = $data_siswa['kelas'] ?? ''; ?>
                        <a href="nilai_siswa_guru rpl 1.php?kelas=<?= urlencode($kelas_asal); ?>&mapel=<?= urlencode($nama_mapel); ?>" class="btn btn-sapphire-secondary btn-sm px-4 py-2">Kembali</a>
                        <button type="submit" name="simpan" class="btn btn-sapphire-primary btn-sm px-4 py-2">Simpan Nilai</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php 
    if (file_exists('footer.php')) { require_once('footer.php'); } 
    else { echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>'; }
    ?>
</body>
</html>