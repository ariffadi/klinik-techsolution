<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>

<head>

    <title>TechSolution Internal Server</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <h1>TechSolution Internal Server</h1>
    <h2>Sistem Informasi Klinik</h2>

    <a href="tambah.php">Tambah Data Pasien</a>

    <table>

        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Umur</th>
            <th>Jenis Kelamin</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php

        $data = mysqli_query($conn, "SELECT * FROM pasien");

        while ($d = mysqli_fetch_array($data)) {

        ?>

            <tr>

                <td><?php echo $d['id']; ?></td>
                <td><?php echo $d['nama']; ?></td>
                <td><?php echo $d['umur']; ?></td>
                <td><?php echo $d['jenis_kelamin']; ?></td>
                <td><?php echo $d['status']; ?></td>

                <td>

                    <a href="edit.php?id=<?php echo $d['id']; ?>">Edit</a>
                    <a href="hapus.php?id=<?php echo $d['id']; ?>">Hapus</a>

                </td>

            </tr>

        <?php
        }
        ?>

    </table>

</body>

</html>