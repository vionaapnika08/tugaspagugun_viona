<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$username = $_SESSION['username'] ?? 'user';
$nama     = $_SESSION['nama'] ?? 'admin';
$role     = $_SESSION['role'] ?? '';
?>

<!-- Awal Navbar -->
<nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm mb-4">
  <div class="container-fluid px-4">
    <!-- Brand / Logo (Sudah diisi teks agar muncul) -->
    <a class="navbar-brand fw-bold text-primary" href="tabel.php">🏛️ </a>
    
    <!-- Tombol Toggler untuk HP/Mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Konten Navbar yang bisa di-collapse -->
    <div class="collapse navbar-collapse" id="navbarNav">
      
      <!-- Menu Sebelah Kiri (Dinamis berdasarkan Role) -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        
        <?php if ($role === 'admin') { ?>
            <!-- Menu Admin -->
            <li class="nav-item">
                <a class="nav-link" href="tabel.php">Home</a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    User
                </a>
                <ul class="dropdown-menu shadow-sm border-0">
                    <li><a class="dropdown-item" href="tabel.php">Daftar User</a></li>
                    <li><a class="dropdown-item" href="tabel2.php">Daftar User 2</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="formadmin.php">Tambah User 1</a></li>
                    <li><a class="dropdown-item" href="form.php">Tambah User 2</a></li>
                    <li><a class="dropdown-item" href="formuser.php">Tambah User 3</a></li>
                </ul>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Siswa
                </a>
                <ul class="dropdown-menu shadow-sm border-0">
                    <li><a class="dropdown-item" href="daftar_siswa2.php">Daftar Siswa</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="form.php">Tambah Siswa</a></li>
                </ul>
            </li> 
            
            <li class="nav-item dropdown">
               <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Guru
               </a>
               <ul class="dropdown-menu shadow-sm border-0">
                    <li><a class="dropdown-item" href="daftar_guru2.php">Daftar Guru</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="form_guru.php">Tambah Guru</a></li>
               </ul>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Mapel
                </a>
                <ul class="dropdown-menu shadow-sm border-0">
                    <li><a class="dropdown-item" href="tabel_mapel.php">Daftar Mapel</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="form_mapel.php">Tambah Mapel</a></li>
                </ul>
            </li>
            
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Mengajar
                </a>
                <ul class="dropdown-menu shadow-sm border-0">
                    <li><a class="dropdown-item" href="tabel_mengajar.php">Daftar Mengajar</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="form_mengajar.php">Tambah Mengajar</a></li>
                </ul>
            </li>

        <?php } elseif ($role === 'guru') { ?>
            <!-- Menu Guru -->
            <li class="nav-item">
                <a class="nav-link" href="daftar_guru.php">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="daftar_kelas_guru.php">Nilai Siswa</a>
            </li>
            

        <?php } elseif ($role === 'siswa') { ?>
            <!-- Menu Siswa -->
            <li class="nav-item">
                <a class="nav-link active" href="daftar_siswa.php">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="nilai_siswa.php">Nilai Siswa</a>
            </li>
        <?php } ?>

      </ul>

      <!-- Bagian Sebelah Kanan (Search, Profil & Logout) -->
      <div class="d-flex align-items-center">
          <!-- Form Search -->
          <form class="d-flex me-3" action="tabel.php" method="GET">
              <input class="form-control me-2" type="search" name="keyword" placeholder="Search..." aria-label="Search" required>
              <button class="btn btn-outline-primary" type="submit">Search</button>
          </form>

          <ul class="navbar-nav">
              <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      <?php echo htmlspecialchars($nama); ?> ( <?php echo htmlspecialchars($role ?: 'siswa'); ?> )
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                      <li><a class="dropdown-item" href="profil.php">Profile</a></li>
                      <li><a class="dropdown-item" href="edit_akun_siswa.php">Pengaturan</a></li>
                      <li><hr class="dropdown-divider"></li>
                      <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                  </ul>
              </li>
          </ul>
      </div>

    </div>
  </div>
</nav>
<!-- Akhir Navbar -->