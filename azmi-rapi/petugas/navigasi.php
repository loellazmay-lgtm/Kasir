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
            <a class="nav-link active" href="index.php">Dashboard</a>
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
            <a class="nav-link" href="pembelian.php">Transaksi Kasir</a>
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
        <h3 class="fw-bold mb-1">Riwayat Transaksi Penjualan</h3>
        <p class="text-muted mb-0">Daftar transaksi penjualan terbaru di SAZPAD STORE</p>
      </div>
      <a href="registrasi.php" class="btn btn-accent fw-semibold">+ Transaksi Baru</a>
    </div>

    <div class="card card-clean">
      <div class="card-header">Log Penjualan</div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-clean mb-0">
            <thead>
              <tr>
                <th width="6%" class="text-center">No</th>
                <th width="22%">Tanggal</th>
                <th width="18%">ID Penjualan</th>
                <th width="32%">Pelanggan</th>
                <th width="22%" class="text-end">Total Harga</th>
              </tr>
            </thead>
            <tbody>
              <?php
              include "../conn/koneksi.php";
              $jumlah_per_halaman = 10;
              $halaman = isset($_GET['page']) ? (int)$_GET['page'] : 1;
              if ($halaman < 1) $halaman = 1;
              $offset = ($halaman - 1) * $jumlah_per_halaman;

              $P = "SELECT * FROM penjualan ORDER BY TanggalPenjualan DESC, PenjualanID DESC LIMIT $offset, $jumlah_per_halaman";
              $Q = mysqli_query($koneksi, $P);
              $no = $offset;
              while ($D = mysqli_fetch_row($Q)) {
                $tgl_beli = date('d M Y', strtotime($D[1]));
                $no = $no + 1;
                $pelanggan = "select * from pelanggan where PelangganID='$D[3]'";
                $querypelanggan = mysqli_query($koneksi, $pelanggan);
                $datapelanggan = mysqli_fetch_row($querypelanggan);
                $nama_plg = $datapelanggan ? $datapelanggan[1] : '-';

                echo "
                <tr>
                  <td class='text-center'>$no</td>
                  <td>$tgl_beli</td>
                  <td><span class='badge bg-secondary-subtle text-dark'>TRX-$D[0]</span></td>
                  <td><span class='text-muted small'>#$D[3]</span> &bull; <strong>$nama_plg</strong></td>
                  <td class='text-end fw-semibold text-success'>Rp " . number_format($D[2], 0, ",", ".") . "</td>
                </tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>

      <?php
      $query_total = "SELECT COUNT(*) as total FROM penjualan";
      $Qquery = mysqli_query($koneksi, $query_total);
      $data = mysqli_fetch_row($Qquery);
      $total_data = $data[0];
      $jumlah_halaman = ceil($total_data / $jumlah_per_halaman);
      if ($jumlah_halaman > 1) {
        echo '<div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">';
        echo "<small class='text-muted'>Halaman $halaman dari $jumlah_halaman (Total $total_data transaksi)</small>";
        echo '<nav><ul class="pagination pagination-sm mb-0">';
        for ($i = 1; $i <= $jumlah_halaman; $i++) {
          $act = ($i == $halaman) ? 'active' : '';
          echo "<li class='page-item $act'><a class='page-link' href='?page=$i'>$i</a></li>";
        }
        echo '</ul></nav></div>';
      }
      $koneksi->close();
      ?>
    </div>
  </main>

  <footer class="store-footer py-3 text-center">
    <div class="container">
      Copyright &copy; 2024 - 2026 <strong>SAZPAD STORE</strong> &bull; PT. SAZPAD INDONESIA
    </div>
  </footer>
</body>
</html>
