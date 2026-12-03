<?php
session_start();
session_destroy();

unset($_SESSION['id_kasir']);
echo"<script>parent.location='../index.php';</script>";

?>