<?php
include '../config/koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM dana_keluar WHERE id='$id'");

header("Location: dana_keluar.php");