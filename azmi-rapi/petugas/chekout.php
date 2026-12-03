<?php
session_start();
$penjualanid=$_GET['penjualanid'];
$total=$_GET['total'];
$date=date('Y-m-d');
$pelangganid=$_SESSION['pelanggan_id'];
echo"$penjualanid - $total - $date - $pelangganid";

include"../conn/koneksi.php";
$perintah="INSERT INTO penjualan values('$penjualanid','$date',
            '$total','$pelangganid')";
$query=mysqli_query($koneksi,$perintah);

if($query)
 {echo"<script>parent.location='print.php'</script>";}
else
 {echo"<script>alert('gagal');parent.location='print.php'</script>";}