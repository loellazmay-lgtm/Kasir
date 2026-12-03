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
            <a class="nav-link active" href="registrasi.php">Registrasi Pelanggan</a>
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
    <div class="mb-4">
      <h3 class="fw-bold mb-1">Data &amp; Registrasi Pelanggan</h3>
      <p class="text-muted mb-0">Daftarkan pelanggan baru atau pilih pelanggan terdaftar untuk memulai transaksi kasir</p>
    </div>

    <div class="row g-4">
      <div class="col-lg-4">
        <div class="card card-clean">
          <div class="card-header">Registrasi Pelanggan Baru</div>
          <div class="card-body">
            <form action="proregistrasi.php" method="get">
              <div class="mb-3">
                <label class="form-label fw-medium">ID Pelanggan</label>
                <input type="text" class="form-control" name="id_pelanggan" placeholder="Contoh: PLG01" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-medium">Nama Pelanggan</label>
                <input type="text" class="form-control" name="nama_pelanggan" placeholder="Nama lengkap pelanggan" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-medium">Alamat</label>
                <input type="text" class="form-control" name="alamat" placeholder="Alamat domisili" required>
              </div>
              <div class="mb-4">
                <label class="form-label fw-medium">Nomor HP</label>
                <input type="text" class="form-control" name="nomor_hp" placeholder="08xxxxxxxxxx" required>
              </div>
              <div class="d-grid">
                <button type="submit" class="btn btn-brand">Simpan &amp; Lanjut Transaksi</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="card card-clean">
          <div class="card-header">Daftar Pelanggan Terdaftar</div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover table-clean mb-0">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Nama Pelanggan</th>
                    <th>Alamat</th>
                    <th>Nomor HP</th>
                    <th class="text-center">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  include "../conn/koneksi.php";
                  $perintah = "select * from pelanggan";
                  $query = mysqli_query($koneksi, $perintah);
                  while ($data = mysqli_fetch_row($query)) {
                    echo "
                    <tr>
                      <td class='fw-semibold'>$data[0]</td>
                      <td class='fw-medium'>$data[1]</td>
                      <td>$data[2]</td>
                      <td>$data[3]</td>
                      <td class='text-center text-nowrap'>
                        <a href='pembelian.php?id_registrasi=$data[0]&nama_pelanggan=" . urlencode($data[1]) . "' class='btn btn-sm btn-success me-1'>Proses Kasir</a>
                        <a href='ubah_pelanggan.php?PelangganID=$data[0]&NamaPelanggan=" . urlencode($data[1]) . "&Alamat=" . urlencode($data[2]) . "&NomorTelpon=" . urlencode($data[3]) . "' class='btn btn-sm btn-outline-primary me-1'>Ubah</a>
                        <a href='hapus_pelanggan.php?id_registrasi=$data[0]' class='btn btn-sm btn-outline-danger' onclick=\"return confirm('Yakin ingin menghapus pelanggan $data[1]?')\">Hapus</a>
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
