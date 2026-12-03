<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include "../conn/koneksi.php";
$perintah = "SELECT * FROM penjualan order by PenjualanID desc";
$query = mysqli_query($koneksi, $perintah);
$data = mysqli_fetch_row($query);
$databaru = ($data ? $data[0] : 0) + 1;
$_SESSION['penjualan_id'] = "$databaru";
$_SESSION['pelanggan_id'] = isset($_GET['id_registrasi']) ? $_GET['id_registrasi'] : '';
$_SESSION['nama_pelanggan'] = isset($_GET['nama_pelanggan']) ? $_GET['nama_pelanggan'] : '';
if (empty($_GET['id_registrasi']) or empty($_GET['nama_pelanggan'])) {
  echo "<script>parent.location='registrasi.php';</script>";
  exit;
}
$date = date('d M Y');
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
        <h3 class="fw-bold mb-1">Transaksi Kasir (POS)</h3>
        <p class="text-muted mb-0">Kelola keranjang belanja pelanggan sebelum proses checkout</p>
      </div>
      <a href="produk.php" class="btn btn-brand fw-semibold">+ Tambah Produk ke Keranjang</a>
    </div>

    <div class="row g-4">
      <div class="col-lg-8">
        <div class="card card-clean">
          <div class="card-header d-flex justify-content-between align-items-center">
            <span>Daftar Item Belanja</span>
            <span class="badge bg-primary-subtle text-primary">TRX-<?php echo $databaru; ?></span>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover table-clean mb-0">
                <thead>
                  <tr>
                    <th class="text-center">No</th>
                    <th>ID Produk</th>
                    <th>Nama Produk</th>
                    <th class="text-end">Harga Satuan</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Subtotal</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $perintah = "select * from detailpenjualan where PenjualanID='$_SESSION[penjualan_id]'";
                  $query = mysqli_query($koneksi, $perintah);
                  $no = 0;
                  $total = 0;
                  while ($data = mysqli_fetch_row($query)) {
                    $no = $no + 1;
                    $perintah2 = "select * from produk where ProdukID='$data[2]'";
                    $query2 = mysqli_query($koneksi, $perintah2);
                    $data2 = mysqli_fetch_row($query2);
                    $total = $total + $data[4];
                    echo "
                    <tr>
                      <td class='text-center'>$no</td>
                      <td class='fw-semibold'>$data[2]</td>
                      <td>$data2[1]</td>
                      <td class='text-end'>Rp " . number_format($data2[2], 0, ",", ".") . "</td>
                      <td class='text-center'><span class='badge bg-light text-dark border px-2'>$data[3]</span></td>
                      <td class='text-end fw-semibold'>Rp " . number_format($data[4], 0, ",", ".") . "</td>
                      <td class='text-center'>
                        <a href='hapus_detailpenjualan.php?id=$data[0]' class='btn btn-sm btn-outline-danger' onclick=\"return confirm('Hapus item ini dari keranjang?')\">Hapus</a>
                      </td>
                    </tr>";
                  }
                  if ($no == 0) {
                    echo "<tr><td colspan='7' class='text-center text-muted py-4'>Keranjang masih kosong. Klik <strong>+ Tambah Produk ke Keranjang</strong> untuk memilih barang.</td></tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="card card-clean">
          <div class="card-header">Ringkasan Transaksi</div>
          <div class="card-body">
            <ul class="list-group list-group-flush mb-3">
              <li class="list-group-item px-0 d-flex justify-content-between">
                <span class="text-muted">No. Transaksi</span>
                <span class="fw-semibold">TRX-<?php echo $databaru; ?></span>
              </li>
              <li class="list-group-item px-0 d-flex justify-content-between">
                <span class="text-muted">Tanggal</span>
                <span class="fw-semibold"><?php echo $date; ?></span>
              </li>
              <li class="list-group-item px-0 d-flex justify-content-between">
                <span class="text-muted">ID Pelanggan</span>
                <span class="fw-semibold"><?php echo htmlspecialchars($_SESSION['pelanggan_id']); ?></span>
              </li>
              <li class="list-group-item px-0 d-flex justify-content-between">
                <span class="text-muted">Nama Pelanggan</span>
                <span class="fw-semibold"><?php echo htmlspecialchars($_SESSION['nama_pelanggan']); ?></span>
              </li>
            </ul>

            <div class="p-3 rounded-3 bg-light border mb-3">
              <div class="small text-muted mb-1">TOTAL PEMBAYARAN</div>
              <div class="h3 fw-bold text-success mb-0">Rp <?php echo number_format($total, 0, ",", "."); ?></div>
            </div>

            <div class="d-grid gap-2">
              <a href="chekout.php?penjualanid=<?php echo $databaru; ?>&total=<?php echo $total; ?>" class="btn btn-success btn-lg fw-semibold" onclick="return confirm('Proses dan cetak struk transaksi ini?')">
                Proses &amp; Cetak Struk
              </a>
              <a href="produk.php" class="btn btn-outline-primary">+ Pilih Produk Lainnya</a>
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
