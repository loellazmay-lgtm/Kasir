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
            <a class="nav-link active" href="index.php">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="registrasi.php">Registrasi User</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="pendataan_barang.php">Pendataan Barang</a>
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
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
      <div>
        <h3 class="fw-bold mb-1">Rincian Transaksi Periode <?php echo htmlspecialchars($_GET['kunci']); ?></h3>
        <p class="text-muted mb-0">Daftar transaksi penjualan yang tercatat pada periode terpilih</p>
      </div>
      <a href="index.php" class="btn btn-outline-secondary">&larr; Kembali ke Dashboard</a>
    </div>

    <div class="card card-clean">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-clean mb-0">
            <thead>
              <tr>
                <th width="6%" class="text-center">No</th>
                <th width="18%">ID Penjualan</th>
                <th width="18%">ID Pelanggan</th>
                <th width="28%">Tanggal</th>
                <th width="30%" class="text-end">Total Harga</th>
              </tr>
            </thead>
            <tbody>
              <?php
              include "../conn/koneksi.php";
              $kunci = $_GET['kunci'];
              $no = 0;
              $perintahrincian = "select * from penjualan where TanggalPenjualan between '$kunci-01' AND '$kunci-31'";
              $queryrincian = mysqli_query($koneksi, $perintahrincian);
              while ($datarincian = mysqli_fetch_row($queryrincian)) {
                $no = $no + 1;
                echo "
                <tr>
                  <td class='text-center'>$no</td>
                  <td><span class='badge bg-secondary-subtle text-dark'>#$datarincian[0]</span></td>
                  <td>$datarincian[3]</td>
                  <td>$datarincian[1]</td>
                  <td class='text-end text-success fw-medium'>Rp " . number_format($datarincian[2], 0, ",", ".") . "</td>
                </tr>";
              }
              $perintahsaldo = "select sum(TotalHarga) from penjualan where TanggalPenjualan between '$kunci-01' AND '$kunci-31'";
              $querysaldo = mysqli_query($koneksi, $perintahsaldo);
              $datasaldo = mysqli_fetch_row($querysaldo);
              $total_periode = $datasaldo[0] ? $datasaldo[0] : 0;
              ?>
            </tbody>
            <tfoot>
              <tr class="table-light">
                <td colspan="4" class="text-end fw-bold">TOTAL KESELURUHAN PERIODE</td>
                <td class="text-end fw-bold text-success fs-6">Rp <?php echo number_format($total_periode, 0, ",", "."); ?></td>
              </tr>
            </tfoot>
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
