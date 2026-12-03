<?php
session_start();
include"../conn/koneksi.php";
$perintah="delete from detailpenjualan where DetailID='$_GET[id]'";
$query=mysqli_query($koneksi,$perintah);
echo"<script>parent.location='pembelian.php?id_registrasi=$_SESSION[pelanggan_id]&nama_pelanggan=$_SESSION[nama_pelanggan]';</script>";