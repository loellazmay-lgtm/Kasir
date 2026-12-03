<!DOCTYPE html>
<html lang="id">
<head>
  <title>Login - SAZPAD STORE</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" href="img/icn.png">
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/custom.css" rel="stylesheet">
  <script src="js/bootstrap.bundle.min.js"></script>
</head>
<body>
  <div class="login-wrapper">
    <div class="login-card">
      <div class="row g-0">
        <div class="col-lg-5 login-brand-side d-flex flex-column justify-content-center align-items-center text-center">
          <img src="img/ICN.png" class="img-fluid mb-4" alt="Logo SAZPAD STORE">
          <h3 class="fw-bold mb-2">SAZPAD STORE</h3>
          <p class="small text-light opacity-75 mb-0">Jl. KH. Ahmad Dahlan RT/RW 02/03, Kel. Petir, Kec. Cipondoh, Kota Tangerang</p>
        </div>
        <div class="col-lg-7 p-4 p-md-5 d-flex flex-column justify-content-center">
          <div class="mb-4">
            <span class="badge bg-danger-subtle text-danger fw-semibold px-3 py-2 rounded-pill mb-2">Sistem Kasir &amp; Inventori</span>
            <h2 class="fw-bold mb-1">Selamat Datang</h2>
            <p class="text-muted mb-0">Silakan masuk menggunakan akun Administrator atau Petugas.</p>
          </div>

          <form action="proses_login.php" method="get">
            <div class="mb-3">
              <label class="form-label fw-semibold" for="inputUsername">Username</label>
              <input type="text" id="inputUsername" class="form-control form-control-lg" placeholder="Masukkan username" name="Username" required autofocus>
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold" for="inputPassword">Password</label>
              <input type="password" id="inputPassword" class="form-control form-control-lg" placeholder="Masukkan password" name="Password" required>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-brand btn-lg fw-semibold">Masuk ke Aplikasi</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <footer class="store-footer py-3 text-center">
    <div class="container">
      Copyright &copy; 2024 - 2026 <strong>PT. SAZPAD INDONESIA</strong>. All Rights Reserved.
    </div>
  </footer>
</body>
</html>
