<?php

$conn = mysqli_connect("localhost", "root", "", "klinik");

if (!$conn) {
    die("Koneksi database gagal");
}
