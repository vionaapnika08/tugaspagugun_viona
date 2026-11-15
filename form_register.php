<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Akun Siswa</title>
    <!-- Link CSS Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center py-4" style="min-height: 100vh;">

    <!-- Container Utama di Tengah -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">

                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-4">

                        <h3 class="fw-bold mb-3 text-center text-primary">Register Siswa</h3>
                        <p class="text-muted text-center small mb-4">Silakan isi data diri dan akun Anda.</p>

                        <form action="aksi_register.php" method="POST">

                            <h6 class="fw-bold text-secondary mb-2">Data Profil Siswa</h6>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">NIS</label>
                                <input type="text" class="form-control" name="nis" placeholder="Contoh: 12345678" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Siswa</label>
                                <input type="text" class="form-control" name="nama_siswa" placeholder="Contoh: Ujang A" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Kelas</label>
                                <input type="text" class="form-control" name="kelas" placeholder="Contoh: XI-RPL-1" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Jenis Kelamin:</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="L" checked>
                                        <label class="form-check-label" for="laki">Laki-laki</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="P">
                                        <label class="form-check-label" for="perempuan">Perempuan</label>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="my-4">

                            <h6 class="fw-bold text-secondary mb-2">Data Kredensial Akun</h6>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Username</label>
                                <input type="text" class="form-control" name="username" placeholder="Contoh: ujang123" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="Contoh: password123" required>
                                <input type="hidden" name="role" value="siswa">
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="login.php" class="btn btn-outline-secondary btn-sm px-3">Kembali ke Login</a>
                                <button type="submit" name="tambah2" class="btn btn-primary btn-sm px-4">Daftar Sekarang</button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>