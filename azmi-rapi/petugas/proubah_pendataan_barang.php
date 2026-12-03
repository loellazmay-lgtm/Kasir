<?php

$koneksi=mysqli_connect("localhost","root","","kasir");
$perintah="UPDATE `produk` SET `NamaProduk` = '$_GET[nama_produk]', `Harga` = '$_GET[harga]', `Stok` = '$_GET[stok]' WHERE `produk`.`ProdukID` = '$_GET[id_produk]'";
$query=mysqli_query($koneksi,$perintah);

if($query)
    {
        echo"<script>parent.location='pendataan_barang.php?ProdukID=$_GET[id_produk]&NamaProduk=$_GET[nama_produk]&Harga=$_GET[harga]&Stok=$_GET[stok]';</script>";
    }
else{
        echo"<script>alert('gagal');parent.location='pendataan_barang.php';
             </script>";
    }
?>