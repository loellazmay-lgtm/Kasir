<?php
$id_registrasi=$_GET['id_registrasi']; echo"$id_registrasi";

include"../conn/koneksi.php";
$perintah="DELETE FROM pelanggan WHERE PelangganID='$id_registrasi'";
$query=mysqli_query($koneksi,$perintah);
if($query)
{
    echo"<script>parent.location='registrasi.php';</script>"
    ;
}
else
{
     echo"<script>alert('gagal menghapus');parent.location='registrasi.php';</script>";
}