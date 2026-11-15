<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User</title>
    <!-- Link CSS Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts: Cinzel & Quicksand -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        /* Styling Utama Tema Kerajaan (Nuansa Sapphire & Emas) + Background Foto */
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(rgba(16, 42, 67, 0.45), rgba(10, 25, 41, 0.6)), 
                        url('img/form3.jpg') no-repeat center center fixed;
            background-size: cover;
            background-attachment: fixed;
            color: #f0f4f8;
            min-height: 100vh;
        }

        /* PENGAMAN NAVBAR: Efek Transparan Blur & Penyesuaian Warna Teks */
        .navbar {
            position: relative;
            z-index: 1050;
            background-color: rgba(16, 42, 67, 0.8) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        .navbar .nav-link, 
        .navbar .navbar-brand {
            color: #fef3c7 !important; /* Warna teks menu navbar agar kontras dengan background gelap */
            font-weight: 500;
        }
        .navbar .nav-link:hover {
            color: #ffffff !important;
        }
        .navbar .dropdown-menu {
            background-color: #102a43;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }
        .navbar .dropdown-item {
            color: #f0f4f8;
        }
        .navbar .dropdown-item:hover {
            background-color: rgba(36, 59, 83, 0.8);
            color: #fef3c7;
        }

        /* Judul dengan font ala Prasasti Yunani */
        h4 {
            font-family: 'Cinzel', serif;
            color: #fef3c7;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }
        .text-muted {
            color: #9fb3c8 !important;
        }

        /* Card Kontainer dengan Efek Kaca Transparan & Marmer Sapphire */
        .sapphire-card-container {
            background: rgba(255, 255, 255, 0.22); /* Transparan agar foto latar belakang kelihatan */
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(212, 175, 55, 0.45); /* Sentuhan garis emas */
            box-shadow: 0 15px 35px 0 rgba(0, 0, 0, 0.6);
            border-radius: 1rem;
            padding: 2.5rem !important;
            margin-top: 2rem;
            margin-bottom: 2rem;
            color: #f0f4f8;
        }

        /* Form Controls Transparan */
        .form-control, .form-select {
            border: 1px solid rgba(159, 179, 200, 0.5);
            border-radius: 0.5rem;
            font-family: 'Quicksand', sans-serif;
            background-color: rgba(16, 42, 67, 0.4);
            color: #fff !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: #d4af37;
            background-color: rgba(16, 42, 67, 0.7);
            color: #fff !important;
            box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.25);
        }
        .form-control::placeholder {
            color: rgba(240, 244, 248, 0.6) !important;
        }
        .form-label {
            color: #fef3c7;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.8);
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
            background-color: rgba(240, 244, 248, 0.85);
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

        .box-siswa,
        .box-guru,
        .box-jk {
            display: none;
        }
    </style>
</head>
<body>

    <?php 
    // LINK NAVBAR: Memanggil menu navigasi atas
    require_once "navbar.php"; 
    ?>

    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="card sapphire-card-container border-0">
                    <div class="card-body p-0">

                        <!-- LINK AKSI: Mengirim data ke file aksi_tambah_user.php -->
                        <form action="aksi_tambah_user.php" method="POST">
                            <h4 class="fw-bold mb-4 text-center">🏛️ Data Kredensial Akun</h4>

                            <div class="mb-3">
                                <label class="form-label small">Username</label>
                                <input type="text" class="form-control" name="username" placeholder="Contoh: ujang123" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="Contoh: password123" required>
                            </div>

                            <div class="mb-3">
                                <label for="role" class="form-label small">Pilih Role</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="" selected disabled>-- Pilih Role --</option>
                                    <option value="siswa">Siswa</option>
                                    <option value="guru">Guru</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>

                            <!-- INPUT KHUSUS SISWA -->
                            <div class="mb-3 box-siswa">
                                <label class="form-label small">Nama Siswa</label>
                                <input type="text" class="form-control" name="nama_siswa" placeholder="Masukkan nama siswa">
                            </div>

                            <div class="mb-3 box-siswa">
                                <label class="form-label small">NIS</label>
                                <input type="text" class="form-control" name="nis" placeholder="Masukkan NIS">
                            </div>

                            <div class="mb-3 box-siswa">
                                <label class="form-label small">Kelas</label>
                                <input type="text" class="form-control" name="kelas" placeholder="Contoh: XII RPL 1">
                            </div>

                            <!-- INPUT KHUSUS GURU -->
                            <div class="mb-3 box-guru">
                                <label class="form-label small">Nama Guru</label>
                                <input type="text" class="form-control" name="nama" placeholder="Masukkan nama guru">
                            </div>

                            <div class="mb-3 box-guru">
                                <label class="form-label small">NIP</label>
                                <input type="text" class="form-control" name="nip" placeholder="Masukkan NIP">
                            </div>

                            <!-- INPUT JENIS KELAMIN -->
                            <div class="mb-3 box-jk">
                                <label class="form-label small">Jenis Kelamin</label>
                                <select class="form-select" name="jenis_kelamin">
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>

                            <!-- Tombol Aksi & Link Tombol Kembali -->
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <!-- LINK KEMBALI -->
                                <a href="tabel.php" class="btn btn-sapphire-secondary btn-sm px-4 py-2">Kembali</a>
                                <button type="submit" name="tambah2" class="btn btn-sapphire-primary btn-sm px-4 py-2">Simpan Data</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script JavaScript untuk memunculkan input dinamis -->
    <script>
        document.getElementById('role').addEventListener('change', function () {
            let role = this.value;
            let boxSiswa = document.querySelectorAll('.box-siswa');
            let boxGuru = document.querySelectorAll('.box-guru');
            let boxJk = document.querySelector('.box-jk');

            boxSiswa.forEach(el => el.style.display = 'none');
            boxGuru.forEach(el => el.style.display = 'none');
            boxJk.style.display = 'none';

            if (role === 'siswa') {
                boxSiswa.forEach(el => el.style.display = 'block');
                boxJk.style.display = 'block';
            } else if (role === 'guru') {
                boxGuru.forEach(el => el.style.display = 'block');
                boxJk.style.display = 'block';
            }
        });
    </script>

    <?php 
    // LINK FOOTER (Memuat footer terpusat beserta script Bootstrap & tag penutup HTML)
    if (file_exists('footer.php')) {
        require_once "footer.php"; 
    } else {
        echo '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>';
        echo '</body></html>';
    }
    ?>
</body>
</html>