<?php

$koneksi=mysqli_connect("localhost","root","","kasir");
$perintah="INSERT INTO produk values('$_GET[id_produk]','$_GET[nama_produk]','$_GET[harga]','$_GET[stok]')";
$query=mysqli_query($koneksi,$perintah);

if($query)
{
    echo"<script>parent.location='pendataan_barang.php';</script>";
}
else{
    echo"<script>alert('gagal');parent.location='pendataan_barang.php';</script>";
}