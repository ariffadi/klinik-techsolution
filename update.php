<?php

include "koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$umur = $_POST['umur'];
$jk = $_POST['jk'];
$status = $_POST['status'];

mysqli_query($conn, "UPDATE pasien SET
nama='$nama',
umur='$umur',
jenis_kelamin='$jk',
status='$status'
WHERE id='$id'");

header("location:index.php");
