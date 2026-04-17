<?php

include "koneksi.php";

$nama = $_POST['nama'];
$umur = $_POST['umur'];
$jk = $_POST['jk'];
$status = $_POST['status'];

mysqli_query($conn, "INSERT INTO pasien VALUES('','$nama','$umur','$jk','$status')");

header("location:index.php");
