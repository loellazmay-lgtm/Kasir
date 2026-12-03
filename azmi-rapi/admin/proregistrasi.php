<?php
$password=md5($_GET['password']);

$koneksi=mysqli_connect("localhost","root","","kasir");
$perintah="INSERT INTO user values('$_GET[id]','$_GET[username]','$password','$_GET[status]')";
$query=mysqli_query($koneksi,$perintah);

if($query)
{
    echo"<script>parent.location='registrasi.php';</script>";
}
else{
    echo"<script>alert('gagal');parent.location='registrasi.php';</script>";
}