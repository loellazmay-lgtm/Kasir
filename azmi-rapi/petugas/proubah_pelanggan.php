<?php

$koneksi=mysqli_connect("localhost","root","","kasir");
$perintah="UPDATE `pelanggan` SET `NamaPelanggan` = '$_GET[NamaPelanggan]', `Alamat` = '$_GET[Alamat]', `NomorTelepon` = '$_GET[NomorTelpon]' WHERE `pelanggan`.`PelangganID` = '$_GET[PelangganID]'";
$query=mysqli_query($koneksi,$perintah);
//http://localhost/kasir/petugas/proubah_pelanggan.php?PelangganID=4&NamaPelanggan=dio&Alamat=pandeglang&NomorTelpon=1211
if($query)
    {
        echo"<script>parent.location='registrasi.php?id_registrasi=$_GET[id_pelanggan]&nama_pelanggan=$_GET[nama_pelanggan]';</script>";
    }
else{
        echo"<script>alert('gagal');parent.location='registrasi.php';
             </script>";
    }
?>