<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'koneksi.php';

$username = $_SESSION['username'] ?? '';
$role     = $_SESSION['role'] ?? 'siswa';

$nama            = '';
$label_identitas = 'NIS / Kelas';
$nilai_identitas = '';
$jenis_kelamin   = '-';
$badge_color     = 'badge-sapphire-role';
$badge_text      = 'siswa';

// Ambil ID user dari tabel users
$stmt_user = $koneksi->prepare("SELECT id FROM users WHERE username = ?");
$stmt_user->bind_param("s", $username);
$stmt_user->execute();
$user_data = $stmt_user->get_result()->fetch_assoc();
$user_id   = $user_data['id'] ?? 0;

// Ambil data dari database berdasarkan Role
if ($role === 'siswa') {
    $badge_color     = 'badge-sapphire-role';
    $badge_text      = 'siswa';
    $label_identitas = 'NIS / Kelas';
    
    $stmt = $koneksi->prepare("SELECT * FROM siswa WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $nama            = $row['nama_siswa'] ?? '';
        $nis             = $row['nis'] ?? '';
        $kelas           = $row['kelas'] ?? '';
        $jenis_kelamin   = $row['jenis_kelamin'] ?? '-';
        $nilai_identitas = "$nis / $kelas";
    } else {
        $nama = $_SESSION['nama'] ?? 'Siswa';
    }

} elseif ($role === 'guru') {
    $badge_color     = 'badge-sapphire-role';
    $badge_text      = 'guru';
    $label_identitas = 'NIP';

    $stmt = $koneksi->prepare("SELECT * FROM guru WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $nama            = $row['nama'] ?? '';
        $nilai_identitas = $row['nip'] ?? '';
        $jenis_kelamin   = $row['jenis_kelamin'] ?? '-';
    } else {
        $nama = $_SESSION['nama'] ?? 'Guru';
    }

} elseif ($role === 'admin') {
    $badge_color     = 'badge-sapphire-role';
    $badge_text      = 'admin';
    $label_identitas = 'Username';
    $nilai_identitas = $username;
    $nama            = $_SESSION['nama'] ?? 'Admin';
    $jenis_kelamin   = '-';
}

$initial = strtoupper(substr($nama ?: 'U', 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - <?php echo htmlspecialchars($nama); ?> - Royal Sapphire Theme</title>
    <!-- Link CSS Bootstrap 5.3.3 -->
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
        h3, h5 {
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

        /* Avatar Inisial Bulat ala Kuil */
        .sapphire-avatar {
            background: linear-gradient(135deg, #102a43, #243b53);
            border: 2px solid #d4af37;
            color: #fef3c7;
        }

        /* Badge Custom Warna Sapphire */
        .badge-sapphire-role {
            background: linear-gradient(135deg, #102a43, #243b53);
            color: #fef3c7;
            font-weight: 600;
            border: 1px solid rgba(212, 175, 55, 0.4);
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

        .btn-sapphire-outline {
            background-color: #f0f4f8;
            border: 1px solid #9fb3c8;
            color: #334e68;
            font-weight: 600;
            border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .btn-sapphire-outline:hover {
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

<?php include 'navbar.php'; ?>

<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold mb-1">🏛️ Profile Pengguna</h3>
            <p class="text-muted mb-0 small">Informasi akun yang sedang aktif </p>
        </div>
        <a href="javascript:history.back()" class="btn btn-sapphire-outline btn-sm px-3 py-2">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row g-4">
        <!-- Kolom Kiri -->
        <div class="col-lg-4">
            <div class="card sapphire-card border-0 shadow-sm text-center p-4">
                <div class="card-body">
                    <div class="mx-auto mb-3 rounded-circle sapphire-avatar d-flex align-items-center justify-content-center fw-bold shadow" style="width: 100px; height: 100px; font-size: 2.5rem;">
                        <?php echo $initial; ?>
                    </div>
                    <h5 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($nama); ?></h5>
                    <span class="badge <?php echo $badge_color; ?> px-3 py-2 rounded-pill fw-semibold mb-3 text-uppercase">
                        <?php echo $badge_text; ?>
                    </span>
                    <hr class="sapphire-hr my-3">
                    <div class="d-grid gap-2">
                        <a href="form_edit_profile.php" class="btn btn-sapphire-primary btn-sm py-2">
                            <i class="bi bi-pencil-square me-1"></i> Edit Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan -->
        <div class="col-lg-8">
            <!-- Informasi Akun -->
            <div class="card sapphire-card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent py-3 border-0">
                    <h5 class="card-title fw-bold mb-0 text-dark">
                        <i class="bi bi-shield-lock me-2 text-primary"></i>Informasi Akun
                    </h5>
                </div>
                <div class="card-body pt-0">
                    <div class="row py-2 border-bottom border-light">
                        <div class="col-sm-4 text-muted fw-medium">Username</div>
                        <div class="col-sm-8 fw-semibold text-dark"><?php echo htmlspecialchars($username); ?></div>
                    </div>
                    <div class="row py-2">
                        <div class="col-sm-4 text-muted fw-medium">Role</div>
                        <div class="col-sm-8">
                            <span class="badge <?php echo $badge_color; ?> px-2 py-1 text-uppercase">
                                <?php echo htmlspecialchars($role); ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Data Pengguna -->
            <div class="card sapphire-card border-0 shadow-sm">
                <div class="card-header bg-transparent py-3 border-0">
                    <h5 class="card-title fw-bold mb-0 text-dark">
                        <i class="bi bi-person-vcard me-2 text-primary"></i>Data <?php echo ucfirst($role); ?>
                    </h5>
                </div>
                <div class="card-body pt-0">
                    <div class="row py-2 border-bottom border-light">
                        <div class="col-sm-4 text-muted fw-medium">Nama Lengkap</div>
                        <div class="col-sm-8 fw-semibold text-dark"><?php echo htmlspecialchars($nama); ?></div>
                    </div>
                    
                    <?php if ($role !== 'admin'): ?>
                    <div class="row py-2 border-bottom border-light">
                        <div class="col-sm-4 text-muted fw-medium">Jenis Kelamin</div>
                        <div class="col-sm-8 fw-semibold text-dark"><?php echo htmlspecialchars($jenis_kelamin); ?></div>
                    </div>
                    <?php endif; ?>

                    <div class="row py-2">
                        <div class="col-sm-4 text-muted fw-medium"><?php echo $label_identitas; ?></div>
                        <div class="col-sm-8 fw-semibold text-dark"><?php echo htmlspecialchars($nilai_identitas ?: '-'); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Panggil Footer Terpusat (Tanpa duplikat tag HTML/body) -->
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