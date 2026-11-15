
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 col-sm-8">
                <div class="card shadow-sm border-0 p-4 rounded-3">
                    <h3 class="text-center mb-4 text-secondary fs-4">Login</h3>
                    
                    <form action="aksi_login.php" method="POST">
                        <div class="mb-3 text-start">
                            <label for="username" class="form-label text-secondary small">Username</label>
                            <input type="text" class="form-control form-control-sm" id="username" name="username"   placeholder="Masukkan username" required>
                        </div>
                        
                        <div class="mb-3 text-start">
                            <label for="password" class="form-label text-secondary small">Password</label>
                            <input type="password" class="form-control form-control-sm" id="password" name="password"  placeholder="Masukkan password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-2">Login</button>
                    </form>

                    <div class="text-center mt-3">
                        <small class="text-muted">
                            Belum memiliki akun? <a href="form_register.php" class="text-decoration-none">Register</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
?>