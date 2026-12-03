<?php
include"../conn/koneksi.php";
$perintah="DELETE FROM produk WHERE ProdukID='$_GET[id_produk]'";
$query=mysqli_query($koneksi,$perintah);
if($query)
{
    echo"<script>parent.location='pendataan_barang.php';</script>"
    ;
}
else
{
     echo"<script>alert('gagal menghapus');parent.location='pendataan_barang.php';</script>";
}