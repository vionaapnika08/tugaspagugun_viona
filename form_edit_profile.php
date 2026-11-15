<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/** @var mysqli $koneksi */
require_once 'koneksi.php';

$role     = $_SESSION['role'] ?? 'siswa';
$username = $_SESSION['username'] ?? '';
$nama     = $_SESSION['nama'] ?? '';

// Ambil ID user dari tabel users berdasarkan username yang sedang login
$stmt_user = $koneksi->prepare("SELECT id FROM users WHERE username = ?");
$stmt_user->bind_param("s", $username);
$stmt_user->execute();
$user_data = $stmt_user->get_result()->fetch_assoc();
$user_id   = $user_data['id'] ?? 0;

$identitas_val = '';
$label_ident   = '';
$nama_input    = '';
$jenis_kelamin = '';

// Ambil data dari database untuk ditampilkan di form
if ($role === 'guru') {
    $label_ident   = 'NIP';
    $nama_input    = 'nip';
    
    $stmt = $koneksi->prepare("SELECT * FROM guru WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $identitas_val = $row['nip'] ?? '';
        $nama          = $row['nama'] ?? '';
        $jenis_kelamin = $row['jenis_kelamin'] ?? '';
    }
} elseif ($role === 'siswa') {
    $label_ident   = 'NIS'; 
    $nama_input    = 'nis'; 
    
    $stmt = $koneksi->prepare("SELECT * FROM siswa WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $identitas_val = $row['nis'] ?? '';
        $nama          = $row['nama_siswa'] ?? ''; // Sesuai kolom database
        $jenis_kelamin = $row['jenis_kelamin'] ?? '';
    }
} elseif ($role === 'admin') {
    $nama = $_SESSION['nama'] ?? $username;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Edit User (<?php echo ucfirst($role); ?>) </title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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

        /* PENGAMAN NAVBAR: Memastikan navbar aman, di atas elemen lain, dan tidak terganggu */
        .navbar {
            position: relative;
            z-index: 1050;
            background-color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* Judul dengan font ala Prasasti Yunani */
        h5, h6 {
            font-family: 'Cinzel', serif;
            color: #102a43;
        }
        .text-muted {
            color: #627d98 !important;
        }

        /* Card Kontainer dengan Efek Kaca & Marmer Sapphire */
        .sapphire-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(212, 175, 55, 0.35); /* Sentuhan garis emas */
            box-shadow: 0 10px 30px 0 rgba(16, 42, 67, 0.1);
            border-radius: 1rem;
        }

        /* Form Controls */
        .form-control, .form-select {
            border: 1px solid #9fb3c8;
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(255, 255, 255, 0.9);
        }
        .form-control:focus, .form-select:focus {
            border-color: #102a43;
            box-shadow: 0 0 0 0.25rem rgba(16, 42, 67, 0.15);
        }
        .form-label {
            color: #102a43;
            font-weight: 600;
        }

        /* Tombol Aksi Khas Istana Sapphire */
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

        .btn-sapphire-secondary {
            background-color: #f0f4f8;
            border: 1px solid #9fb3c8;
            color: #334e68;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-sapphire-secondary:hover {
            background-color: #e2e8f0;
            color: #102a43;
            transform: translateY(-1px);
        }

        .sapphire-hr {
            border-color: #9fb3c8 !important;
            opacity: 0.25;
        }
    </style>
</head>
<body>

<!-- Panggil Navbar (Aman dan terpusat) -->
<?php 
if (file_exists('navbar.php')) {
    require_once 'navbar.php'; 
}
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            
            <!-- Notifikasi Pesan Sukses -->
            <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses'): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle me-2"></i> Data profil berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card sapphire-card border-0 shadow-sm">
                <div class="card-header bg-transparent py-3 border-0">
                    <h5 class="fw-bold mb-0 text-dark text-center">🏛️ Form Edit User (<?php echo ucfirst($role); ?>)</h5>
                </div>
                <div class="card-body p-4 pt-0">
                    <!-- Form diarahkan ke file aksi_edit_profile.php -->
                    <form action="aksi_edit_profile.php" method="POST">
                        
                        <!-- A. Bagian Data Profil Khusus Guru & Siswa -->
                        <?php if ($role !== 'admin'): ?>
                        <h6 class="fw-bold text-dark mb-3">Data Profil User</h6>
                        
                        <div class="mb-3">
                            <label for="identitas" class="form-label small"><?php echo $label_ident; ?>:</label>
                            <input type="text" class="form-control" id="identitas" name="<?php echo $nama_input; ?>" value="<?php echo htmlspecialchars($identitas_val); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label small">Nama Lengkap:</label>
                            <input type="text" class="form-control bg-light" id="nama" value="<?php echo htmlspecialchars($nama); ?>" readonly>
                            <div class="form-text text-muted small">Nama lengkap tidak dapat diubah di sini.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small d-block">Jenis Kelamin:</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="L" <?php echo ($jenis_kelamin == 'L') ? 'checked' : ''; ?>>
                                <label class="form-check-label text-dark" for="laki">Laki-laki</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="P" <?php echo ($jenis_kelamin == 'P') ? 'checked' : ''; ?>>
                                <label class="form-check-label text-dark" for="perempuan">Perempuan</label>
                            </div>
                        </div>

                        <hr class="sapphire-hr my-4">
                        <?php endif; ?>

                        <!-- B. Bagian Data Kredensial Akun -->
                        <h6 class="fw-bold text-dark mb-3">Data Kredensial Akun</h6>

                        <div class="mb-3">
                            <label for="username" class="form-label small">Username:</label>
                            <input type="text" class="form-control bg-light" id="username" value="<?php echo htmlspecialchars($username); ?>" readonly>
                        </div>

                        <div class="mb-4">
                            <label for="password_baru" class="form-label small">Password Akun Baru:</label>
                            <input type="password" class="form-control" id="password_baru" name="password_baru" placeholder="Password baru | jika tidak diubah, kosongkan">
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="profil.php" class="btn btn-sapphire-secondary btn-sm px-4 py-2">Kembali</a>
                            <button type="submit" class="btn btn-sapphire-primary btn-sm px-4 py-2">Simpan Data</button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Panggil Footer Terpusat (Tanpa duplikat tag HTML/body) -->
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