<?php
$ProdukID=$_GET['ProdukID'];
$stok=$_GET['stok'];

include"../conn/koneksi.php";
$perintah="UPDATE produk SET stok='$stok' WHERE ProdukID='$ProdukID'";
$query=mysqli_query($koneksi,$perintah);

if($query)
    {
        echo"<script>alert('berhasil');
        parent.location='stok_barang.php';</script>";
    }
else
    {
        echo"<script>alert('gagal');
        parent.location='stok_barang.php';</script>";
    }
    