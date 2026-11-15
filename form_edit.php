<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
/** @var mysqli $koneksi */
require_once 'koneksi.php';

// Ambil parameter 'id' dari URL
$id = $_GET['id'] ?? '';

if (empty($id)) {
    echo "<script>alert('ID User tidak ditemukan!'); window.location.href='tabel.php';</script>";
    exit;
}

$id = mysqli_real_escape_string($koneksi, $id);

// 1. Ambil data akun utama dari tabel 'users' terlebih dahulu
$queryUser = mysqli_query($koneksi, "SELECT * FROM users WHERE id = '$id'");
$user      = mysqli_fetch_assoc($queryUser);

if (!$user) {
    echo "<script>alert('Data user tidak ditemukan di database!'); window.location.href='tabel.php';</script>";
    exit;
}

// 2. Deteksi role otomatis: Prioritas dari URL, jika kosong ambil dari kolom role di tabel users
$role = strtolower($_GET['role'] ?? $user['role']);

// 3. Nyiapin variabel buat nampung data detail berdasarkan role
$siswa = null;
$guru  = null;

if ($role == 'siswa') {
    $querySiswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE user_id = '$id'");
    $siswa      = mysqli_fetch_assoc($querySiswa);
} elseif ($role == 'guru') {
    $queryGuru = mysqli_query($koneksi, "SELECT * FROM guru WHERE user_id = '$id'");
    $guru      = mysqli_fetch_assoc($queryGuru);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Edit User (<?= ucfirst($role); ?>) - Royal Purple Theme</title>
    <!-- Manggil CSS Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(rgba(18, 8, 28, 0.45), rgba(21, 9, 36, 0.6)), 
                        url('img/baground_form.jpg') no-repeat center center fixed;
            background-size: cover;
            background-attachment: fixed;
            color: #ebdff7;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR: Efek Transparan Blur & Penyesuaian Teks */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 9999 !important;
            background-color: rgba(32, 16, 51, 0.85) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        .navbar .nav-link, 
        .navbar .navbar-brand {
            color: #fef3c7 !important;
            font-weight: 500;
        }
        .navbar .nav-link:hover {
            color: #ffffff !important;
        }
        .navbar .dropdown-menu {
            background-color: #201033;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }
        .navbar .dropdown-item {
            color: #ebdff7;
        }
        .navbar .dropdown-item:hover {
            background-color: rgba(111, 66, 193, 0.4);
            color: #fef3c7;
        }

        h5, .card-title {
            font-family: 'Cinzel', serif;
            color: #fef3c7 !important;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .purple-card-container {
            background: rgba(32, 16, 51, 0.35); /* Transparan agar foto latar belakang kelihatan */
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(212, 175, 55, 0.45);
            box-shadow: 0 15px 35px 0 rgba(0, 0, 0, 0.6);
            border-radius: 1rem;
            overflow: hidden;
            position: relative;
            z-index: 1;
        }

        .purple-card-header {
            background: linear-gradient(135deg, rgba(32, 16, 51, 0.9), rgba(53, 26, 84, 0.9));
            border-bottom: 1px solid rgba(212, 175, 55, 0.35);
        }

        .form-control, .form-select {
            border: 1px solid rgba(92, 59, 128, 0.7);
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(21, 9, 36, 0.45);
            color: #fef3c7 !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #d4af37;
            background-color: rgba(32, 16, 51, 0.75);
            color: #fef3c7 !important;
            box-shadow: 0 0 0 0.25rem rgba(111, 66, 193, 0.25);
        }
        .form-control::placeholder {
            color: rgba(209, 184, 235, 0.6) !important;
        }
        .form-label {
            color: #fef3c7;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #fef3c7;
            border-bottom: 2px solid #d4af37;
            padding-bottom: 5px;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
            font-family: 'Cinzel', serif;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .btn-purple-primary {
            background: linear-gradient(135deg, #6f42c1, #5a32a3);
            border: 1px solid #d4af37;
            color: #fef3c7;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-purple-primary:hover {
            background: linear-gradient(135deg, #5a32a3, #472685);
            color: #fff;
        }

        .btn-purple-secondary {
            background-color: rgba(38, 18, 18, 0.7);
            border: 1px solid rgba(87, 51, 51, 0.8);
            color: #fce8b2;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-purple-secondary:hover {
            background-color: rgba(56, 16, 16, 0.9);
            color: #fff;
        }
    </style>
</head>
<body>

    <!-- Panggil Navbar Terpusat -->
    <?php 
    if (file_exists('navbar.php')) {
        require_once 'navbar.php'; 
    }
    ?>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-7">
                
                <div class="card purple-card-container border-0 rounded-3">
                    <div class="card-header purple-card-header text-white py-3 text-center">
                        <h5 class="card-title mb-0 fw-bold">🏛️ Form Edit User (<?= ucfirst($role); ?>)</h5>
                    </div>
                    <div class="card-body p-4">

                        <!-- ================================= -->
                        <!-- 1. FORM SISWA -->
                        <!-- ================================= -->
                        <?php if ($role == 'siswa'): ?>
                            <form action="aksi_edit.php?aksi=editsiswa" method="POST">
                                <input type="hidden" name="id_user" value="<?= htmlspecialchars($id); ?>">
                                <input type="hidden" name="role" value="<?= htmlspecialchars($role); ?>">

                                <div class="section-title">Data Profil User</div>

                                <div class="mb-3">
                                    <label class="form-label">NIS:</label>
                                    <input type="text" name="nis" class="form-control" value="<?= htmlspecialchars($siswa['nis'] ?? ''); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap:</label>
                                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($siswa['nama_siswa'] ?? ''); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Kelas:</label>
                                    <input type="text" name="kelas" class="form-control" value="<?= htmlspecialchars($siswa['kelas'] ?? ''); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label d-block">Jenis Kelamin:</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkL" value="L" <?= ($siswa['jenis_kelamin'] ?? '') == 'L' ? 'checked' : ''; ?> required>
                                        <label class="form-check-label text-light" for="jkL">Laki-laki</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkP" value="P" <?= ($siswa['jenis_kelamin'] ?? '') == 'P' ? 'checked' : ''; ?>>
                                        <label class="form-check-label text-light" for="jkP">Perempuan</label>
                                    </div>
                                </div>

                                <div class="section-title">Data Kredensial Akun</div>

                                <div class="mb-3">
                                    <label class="form-label">Username:</label>
                                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username'] ?? ''); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password Akun:</label>
                                    <input type="password" name="password" class="form-control" placeholder="Password baru | jika tidak diubah, kosongkan">
                                </div>

                                <div class="d-flex gap-2 pt-3 justify-content-end">
                                    <a href="tabel.php" class="btn btn-purple-secondary px-4 py-2">Kembali</a>
                                    <button type="submit" class="btn btn-purple-primary px-4 py-2">Simpan Perubahan</button>
                                </div>
                            </form>

                        <!-- ================================= -->
                        <!-- 2. FORM GURU -->
                        <!-- ================================= -->
                        <?php elseif ($role == 'guru'): ?>
                            <form action="aksi_edit.php?aksi=editguru" method="POST">
                                <input type="hidden" name="id_user" value="<?= htmlspecialchars($id); ?>">
                                <input type="hidden" name="role" value="<?= htmlspecialchars($role); ?>">

                                <div class="section-title">Data Profil User</div>

                                <div class="mb-3">
                                    <label class="form-label">NIP:</label>
                                    <input type="text" name="nip" class="form-control" value="<?= htmlspecialchars($guru['nip'] ?? ''); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nama Lengkap:</label>
                                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($guru['nama'] ?? ''); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label d-block">Jenis Kelamin:</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkL" value="L" <?= ($guru['jenis_kelamin'] ?? '') == 'L' ? 'checked' : ''; ?> required>
                                        <label class="form-check-label text-light" for="jkL">Laki-laki</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkP" value="P" <?= ($guru['jenis_kelamin'] ?? '') == 'P' ? 'checked' : ''; ?>>
                                        <label class="form-check-label text-light" for="jkP">Perempuan</label>
                                    </div>
                                </div>

                                <div class="section-title">Data Kredensial Akun</div>

                                <div class="mb-3">
                                    <label class="form-label">Username:</label>
                                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username'] ?? ''); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password Akun:</label>
                                    <input type="password" name="password" class="form-control" placeholder="Password baru | jika tidak diubah, kosongkan">
                                </div>

                                <div class="d-flex gap-2 pt-3 justify-content-end">
                                    <a href="tabel.php" class="btn btn-purple-secondary px-4 py-2">Kembali</a>
                                    <button type="submit" class="btn btn-purple-primary px-4 py-2">Simpan Perubahan</button>
                                </div>
                            </form>

                        <!-- ================================= -->
                        <!-- 3. FORM ADMIN -->
                        <!-- ================================= -->
                        <?php elseif ($role == 'admin'): ?>
                            <form action="aksi_edit.php?aksi=editadmin" method="POST">
                                <input type="hidden" name="id_user" value="<?= htmlspecialchars($id); ?>">
                                <input type="hidden" name="role" value="<?= htmlspecialchars($role); ?>">

                                <div class="section-title">Data Kredensial Akun</div>

                                <div class="mb-3">
                                    <label class="form-label">Username:</label>
                                    <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username'] ?? ''); ?>" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Password Akun Baru:</label>
                                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak mengganti password">
                                </div>

                                <div class="d-flex gap-2 pt-3 justify-content-end">
                                    <a href="tabel.php" class="btn btn-purple-secondary px-4 py-2">Batal</a>
                                    <button type="submit" class="btn btn-purple-primary px-4 py-2">Simpan Perubahan</button>
                                </div>
                            </form>

                        <?php else: ?>
                            <div class="alert alert-danger text-center mb-0">
                                Role tidak valid atau data user tidak dikenali!
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Panggil Footer Terpusat -->
    <?php 
    if (file_exists('footer.php')) {
        require_once 'footer.php'; 
    } else {
        echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>';
        echo '</body></html>';
    }
    ?>
</body>
</html>