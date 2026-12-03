<?php
session_start();

if(empty($_SESSION['id_kasir']))
{
    echo"<script>parent.location='../index.php';</script>";
}
else{}

?>