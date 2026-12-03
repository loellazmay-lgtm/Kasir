<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Struk Transaksi - SAZPAD STORE</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="shortcut icon" href="../img/icn.png">
  <link href="../css/bootstrap.min.css" rel="stylesheet">
  <link href="../css/custom.css" rel="stylesheet">
</head>
<body onload="window.print()">

  <div class="container no-print pt-4">
    <div class="d-flex justify-content-center gap-2">
      <button onclick="window.print()" class="btn btn-brand">Cetak Struk</button>
      <a href="index.php" class="btn btn-outline-secondary">Selesai &amp; Kembali ke Dashboard</a>
    </div>
  </div>

  <div class="receipt-box">
    <div class="text-center mb-3">
      <img src="../img/icn.png" alt="Logo" style="width: 54px; height: 54px; object-fit: contain;" class="mb-2">
      <h4 class="fw-bold mb-0">SAZPAD STORE</h4>
      <div class="small fw-semibold">PT. SAZPAD INDONESIA</div>
      <div class="small mt-1">Jl. KH. Ahmad Dahlan RT/RW 02/03, Kel. Petir, Kec. Cipondoh, Kota Tangerang</div>
    </div>

    <hr style="border-top: 1px dashed #000;">

    <div class="small mb-2">
      <?php
      include "../conn/koneksi.php";
      $penjualan_id = isset($_SESSION['penjualan_id']) ? $_SESSION['penjualan_id'] : '';
      $nama_kasir = isset($_SESSION['nama_kasir']) ? $_SESSION['nama_kasir'] : 'Petugas';
      $perintah = "select * from penjualan where PenjualanID='$penjualan_id'";
      $query = mysqli_query($koneksi, $perintah);
      $data = mysqli_fetch_row($query);
      $tgl_trx = $data ? $data[1] : date('Y-m-d');
      ?>
      <div class="d-flex justify-content-between">
        <span>No. Struk: <strong>TRX-<?php echo htmlspecialchars($penjualan_id); ?></strong></span>
        <span><?php echo htmlspecialchars($tgl_trx); ?></span>
      </div>
      <div>Kasir: <?php echo htmlspecialchars($nama_kasir); ?></div>
    </div>

    <hr style="border-top: 1px dashed #000;">

    <table class="table table-sm table-borderless mb-2" style="font-size: 0.85rem;">
      <thead>
        <tr style="border-bottom: 1px dashed #000;">
          <th>Item</th>
          <th class="text-center">Qty</th>
          <th class="text-end">Harga</th>
          <th class="text-end">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $perintah1 = "select * from detailpenjualan where PenjualanID='$penjualan_id'";
        $query1 = mysqli_query($koneksi, $perintah1);
        $totalharga = 0;
        while ($data1 = mysqli_fetch_row($query1)) {
          $perintah2 = "select * from produk where ProdukID='$data1[2]'";
          $query2 = mysqli_query($koneksi, $perintah2);
          $data2 = mysqli_fetch_row($query2);
          $subtotal = $data1[3] * $data2[2];
          $totalharga = $totalharga + $subtotal;
          echo "
          <tr>
            <td>$data2[1]</td>
            <td class='text-center'>$data1[3]</td>
            <td class='text-end'>" . number_format($data2[2], 0, ",", ".") . "</td>
            <td class='text-end'>" . number_format($subtotal, 0, ",", ".") . "</td>
          </tr>";
        }
        $koneksi->close();
        ?>
      </tbody>
    </table>

    <hr style="border-top: 1px dashed #000;">

    <div class="d-flex justify-content-between fw-bold fs-6 mb-3">
      <span>TOTAL BAYAR</span>
      <span>Rp <?php echo number_format($totalharga, 0, ",", "."); ?></span>
    </div>

    <hr style="border-top: 1px dashed #000;">

    <div class="text-center small">
      <p class="mb-1">Resi ini adalah bukti pembayaran yang sah.</p>
      <p class="mb-1 fw-bold">Terima kasih sudah berbelanja!</p>
      <div class="text-muted" style="font-size: 0.75rem;">
        Email: sazpadoficial.store@gmail.com<br>
        WhatsApp: 0857-1042-7425
      </div>
    </div>
  </div>
</body>
</html>
