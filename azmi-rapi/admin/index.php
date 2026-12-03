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
        <h3 class="fw-bold mb-1">Laporan Rekapitulasi Bulanan</h3>
        <p class="text-muted mb-0">Ringkasan total transaksi penjualan dan akumulasi saldo tahun <?php echo date('Y'); ?></p>
      </div>
      <span class="badge bg-primary-subtle text-primary fs-6 px-3 py-2 rounded-pill">Tahun Buku <?php echo date('Y'); ?></span>
    </div>

    <div class="card card-clean">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Data Rekapitulasi Penjualan per Bulan</span>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-clean mb-0">
            <thead>
              <tr>
                <th width="6%" class="text-center">No</th>
                <th width="28%">Periode</th>
                <th width="24%" class="text-end">Total Transaksi</th>
                <th width="24%" class="text-end">Saldo Akhir</th>
                <th width="18%" class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              include "../conn/koneksi.php";
              $saldoakhir = 0;
              $blnini = date('m');
              $thnini = date('Y');
              $nama_bulan = [
                1 => "JANUARI", 2 => "FEBRUARI", 3 => "MARET", 4 => "APRIL",
                5 => "MEI", 6 => "JUNI", 7 => "JULI", 8 => "AGUSTUS",
                9 => "SEPTEMBER", 10 => "OKTOBER", 11 => "NOVEMBER", 12 => "DESEMBER"
              ];
              for ($periode = 1; $periode <= $blnini; $periode++) {
                $kunci = "$thnini-$periode";
                $perintahsaldo = "select sum(TotalHarga) from penjualan where TanggalPenjualan between '$thnini-$periode-01' AND '$thnini-$periode-31'";
                $querysaldo = mysqli_query($koneksi, $perintahsaldo);
                $datasaldo = mysqli_fetch_row($querysaldo);
                $nominal_bulan = $datasaldo[0] ? $datasaldo[0] : 0;
                $saldoakhir = $saldoakhir + $nominal_bulan;
                $bln_teks = isset($nama_bulan[$periode]) ? $nama_bulan[$periode] : "Bulan $periode";
                echo "
                <tr>
                  <td class='text-center fw-semibold'>$periode</td>
                  <td class='fw-medium'>$bln_teks $thnini</td>
                  <td class='text-end'>Rp " . number_format($nominal_bulan, 0, ",", ".") . "</td>
                  <td class='text-end fw-semibold text-success'>Rp " . number_format($saldoakhir, 0, ",", ".") . "</td>
                  <td class='text-center'>
                    <a href='rincian.php?kunci=$kunci' class='btn btn-sm btn-outline-primary rounded-pill px-3'>Lihat Rincian</a>
                  </td>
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
