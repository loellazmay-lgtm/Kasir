<?php
session_start();
$Username=$_GET['Username'];
$Password=md5($_GET['Password']);
echo "$Username - $Password";

include"koneksi.php";
$perintah="select*from user where Username='$Username' and Password='$Password'";
$query=mysqli_query($koneksi,$perintah);
$data=mysqli_fetch_row($query);
echo"$data[1] - $data[2]";

if($data['1']=="$Username" and $data['2']=="$Password")
{

    if($data['3']=="ADMINISTRATOR")
    {    $_SESSION['id_kasir']="$data[0]";
        $_SESSION['nama_kasir']="$data[1]";
        echo"<script>parent.location='admin/index.php?id=$_SESSION[id_kasir]';</script>";
    }
    else{    $_SESSION['id_kasir']="$data[0]";
        $_SESSION['nama_kasir']="$data[1]";
        echo"<script>parent.location='petugas/index.php?id=$_SESSION[id_kasir]';</script>";
    }
    
}
else{
    echo"<script>alert('data yang dimasukan tidak sesuai');parent.location='index.php';</script>";
}