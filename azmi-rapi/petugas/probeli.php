<?php
session_start();
$id_produk=$_GET['id_produk'];
$harga_produk=$_GET['harga_produk'];
$jumlah=$_GET['jumlah'];

$subtotal=$harga_produk*$jumlah;
echo"$id_produk - $harga_produk - $jumlah - $subtotal";
include"../conn/koneksi.php";
$perintah="INSERT INTO  detailpenjualan values('','$_SESSION[penjualan_id]','$id_produk','$jumlah','$subtotal')";
$query=mysqli_query($koneksi,$perintah);
if($query)
{   $perintah_cekstok="SELECT *FROM produk where ProdukID='$id_produk'";
    $query_cekstok=mysqli_query($koneksi,$perintah_cekstok);
    $data_stok=mysqli_fetch_row($query_cekstok);

    $stok_baru=$data_stok[3]-$jumlah;
    $perintah_updatestok="update produk set stok='$stok_baru' where ProdukID='$id_produk'";
    $query_updatestok=mysqli_query($koneksi,$perintah_updatestok);
    echo"<script>parent.location='pembelian.php?id_registrasi=$_SESSION[pelanggan_id]&nama_pelanggan=$_SESSION[nama_pelanggan]';</script>";
}
else
{
    echo"<script>alert('gagal');parent.location='produk.php';</script>";
}
?>