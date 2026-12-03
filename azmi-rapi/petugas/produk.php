<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>SAZPAD STORE - Petugas Kasir</title>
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
          Panel Petugas Kasir<?php if(!empty($_SESSION['nama_kasir'])) echo " &bull; " . htmlspecialchars($_SESSION['nama_kasir']); ?>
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
            <a class="nav-link" href="registrasi.php">Registrasi Pelanggan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pendataan_barang.php">Pendataan Barang</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="stok_barang.php">Stok Barang</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="pembelian.php">Transaksi Kasir</a>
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
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
      <div>
        <h3 class="fw-bold mb-1">Pilih Produk Pembelian</h3>
        <p class="text-muted mb-0">Masukkan jumlah unit yang dibeli lalu klik tombol Beli</p>
      </div>
      <a href="pembelian.php?id_registrasi=<?php echo isset($_SESSION['pelanggan_id']) ? urlencode($_SESSION['pelanggan_id']) : ''; ?>&nama_pelanggan=<?php echo isset($_SESSION['nama_pelanggan']) ? urlencode($_SESSION['nama_pelanggan']) : ''; ?>" class="btn btn-outline-secondary">&larr; Kembali ke Keranjang</a>
    </div>

    <div class="card card-clean">
      <div class="card-header">Katalog Produk Tersedia</div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-clean mb-0">
            <thead>
              <tr>
                <th>Produk ID</th>
                <th>Nama Produk</th>
                <th class="text-end">Harga</th>
                <th class="text-center">Stok Tersedia</th>
                <th width="160">Jumlah Beli</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              include "../conn/koneksi.php";
              $perintah = "select * from produk";
              $query = mysqli_query($koneksi, $perintah);
              while ($data = mysqli_fetch_row($query)) {
                $stok_habis = ($data[3] <= 0);
                $stok_badge = $stok_habis ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success';
                echo "
                <tr>
                  <form method='get' action='probeli.php'>
                    <td class='fw-semibold'>$data[0]<input type='hidden' value='$data[0]' name='id_produk'></td>
                    <td>$data[1]</td>
                    <td class='text-end'>Rp " . number_format($data[2], 0, ",", ".") . "<input type='hidden' value='$data[2]' name='harga_produk'></td>
                    <td class='text-center'><span class='badge $stok_badge rounded-pill px-3'>$data[3]</span></td>
                    <td>
                      <input type='number' class='form-control form-control-sm' name='jumlah' min='1' max='$data[3]' placeholder='Qty' required " . ($stok_habis ? "disabled" : "") . ">
                    </td>
                    <td class='text-center'>
                      <button type='submit' class='btn btn-sm btn-brand px-3' " . ($stok_habis ? "disabled" : "") . ">+ Beli</button>
                    </td>
                  </form>
                </tr>";
              }
              ?>
            </tbody>
          </table>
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
