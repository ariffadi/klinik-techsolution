<?php

include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM pasien WHERE id='$id'");
$d = mysqli_fetch_array($data);

?>

<h2>Edit Data</h2>

<form action="update.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $d['id']; ?>">

    Nama <br>
    <input type="text" name="nama" value="<?php echo $d['nama']; ?>"><br>

    Umur <br>
    <input type="number" name="umur" value="<?php echo $d['umur']; ?>"><br>

    Jenis Kelamin <br>
    <input type="text" name="jk" value="<?php echo $d['jenis_kelamin']; ?>"><br>

    Status <br>
    <input type="text" name="status" value="<?php echo $d['status']; ?>"><br><br>

    <button type="submit">Update</button>

</form>