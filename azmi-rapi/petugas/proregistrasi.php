<?php

include"../conn/koneksi.php";
$perintah="INSERT INTO pelanggan values('$_GET[id_pelanggan]','$_GET[nama_pelanggan]',
            '$_GET[alamat]','$_GET[nomor_hp]')";
$query=mysqli_query($koneksi,$perintah);

if($query)
    {
        echo"<script>parent.location='pembelian.php?id_registrasi=$_GET[id_pelanggan]&nama_pelanggan=$_GET[nama_pelanggan]';</script>";
    }
else{
        echo"<script>alert('gagal');parent.location='registrasi.php';
             </script>";
    }
?>