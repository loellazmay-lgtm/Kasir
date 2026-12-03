<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>SAZPAD STORE - Administrator</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" href="../img/icn.png">
  <link href="../css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/custom.css" rel="stylesheet">
  <script src="../js/bootstrap.bundle.min.js"></script>
</head>
<body>
  <header class="store-banner py-3">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
      <div class="d-flex align-items-center gap-3 text-center text-md-start">
        <img src="../img/icn.png" alt="Logo" class="brand-logo">
        <div>
          <h4 class="fw-bold mb-0">SAZPAD STORE</h4>
          <small class="text-light opacity-75">Jl. KH. Ahmad Dahlan RT/RW 02/03, Kel. Petir, Kec. Cipondoh, Kota Tangerang</small>
        </div>
      </div>
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-light text-dark px-3 py-2 rounded-pill">
          Panel Administrator<?php if(!empty($_SESSION['nama_kasir'])) echo " &bull; " . htmlspecialchars($_SESSION['nama_kasir']); ?>
        </span>
      </div>
    </div>
  </header>

  <nav class="navbar navbar-expand-lg store-navbar sticky-top">
    <div class="container">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav me-auto my-2 my-lg-0">
          <li class="nav-item">
            <a class="nav-link" href="index.php">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="registrasi.php">Registrasi User</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="pendataan_barang.php">Pendataan Barang</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="stok_barang.php">Stok Barang</a>
          </li>
        </ul>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link logout-link fw-semibold" href="logout.php" onclick="return confirm('Yakin ingin keluar dari aplikasi?')">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="card card-clean">
          <div class="card-header d-flex justify-content-between align-items-center">
            <span>Ubah Data Produk</span>
            <a href="pendataan_barang.php" class="btn btn-sm btn-outline-secondary">Batal</a>
          </div>
          <div class="card-body">
            <form action="proubah_pendataan_barang.php" method="get">
              <div class="mb-3">
                <label class="form-label fw-medium">Produk ID</label>
                <input type="text" readonly class="form-control bg-light" name="id_produk" value="<?php echo htmlspecialchars($_GET['id_produk']); ?>">
              </div>
              <div class="mb-3">
                <label class="form-label fw-medium">Nama Produk</label>
                <input type="text" class="form-control" name="nama_produk" value="<?php echo htmlspecialchars($_GET['nama_produk']); ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-medium">Harga (Rp)</label>
                <input type="number" class="form-control" name="harga" value="<?php echo htmlspecialchars($_GET['harga']); ?>" required>
              </div>
              <div class="mb-4">
                <label class="form-label fw-medium">Stok</label>
                <input type="number" class="form-control" name="stok" value="<?php echo htmlspecialchars($_GET['stok']); ?>" required>
              </div>
              <div class="d-grid">
                <button type="submit" class="btn btn-brand">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="store-footer py-3 text-center">
    <div class="container">
      Copyright &copy; 2024 - 2026 <strong>SAZPAD STORE</strong> &bull; PT. SAZPAD INDONESIA
    </div>
  </footer>
</body>
</html>
