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
    <div class="mb-4">
      <h3 class="fw-bold mb-1">Pendataan Barang</h3>
      <p class="text-muted mb-0">Tambah, ubah, atau hapus katalog produk toko</p>
    </div>

    <div class="row g-4">
      <div class="col-lg-4">
        <div class="card card-clean">
          <div class="card-header">Tambah Produk Baru</div>
          <div class="card-body">
            <form action="propendataan_barang.php" method="get">
              <div class="mb-3">
                <label class="form-label fw-medium">Produk ID</label>
                <input type="text" class="form-control" placeholder="Contoh: PRD001" name="id_produk" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-medium">Nama Produk</label>
                <input type="text" class="form-control" placeholder="Nama sepatu / barang" name="nama_produk" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-medium">Harga (Rp)</label>
                <input type="number" class="form-control" placeholder="0" name="harga" required>
              </div>
              <div class="mb-4">
                <label class="form-label fw-medium">Stok Awal</label>
                <input type="number" class="form-control" placeholder="0" name="stok" required>
              </div>
              <div class="d-grid">
                <button type="submit" class="btn btn-brand">+ Tambahkan Produk</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="card card-clean">
          <div class="card-header">Daftar Katalog Produk</div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover table-clean mb-0">
                <thead>
                  <tr>
                    <th>ID Produk</th>
                    <th>Nama Produk</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Stok</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  include "../conn/koneksi.php";
                  $perintah = "select * from produk";
                  $query = mysqli_query($koneksi, $perintah);
                  while ($data = mysqli_fetch_row($query)) {
                    $stok_cls = ($data[3] <= 5) ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success';
                    echo "
                    <tr>
                      <td class='fw-semibold'>$data[0]</td>
                      <td>$data[1]</td>
                      <td class='text-end'>Rp " . number_format($data[2], 0, ",", ".") . "</td>
                      <td class='text-end'><span class='badge $stok_cls rounded-pill px-3'>$data[3]</span></td>
                      <td class='text-center text-nowrap'>
                        <a href='ubah_pendataan_barang.php?id_produk=$data[0]&nama_produk=" . urlencode($data[1]) . "&harga=$data[2]&stok=$data[3]' class='btn btn-sm btn-outline-primary me-1'>Ubah</a>
                        <a href='hapus_pendataan_barang.php?id_produk=$data[0]' class='btn btn-sm btn-outline-danger' onclick=\"return confirm('Yakin ingin menghapus produk $data[1]?')\">Hapus</a>
                      </td>
                    </tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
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
