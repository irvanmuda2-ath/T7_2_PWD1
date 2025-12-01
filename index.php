<?php
require 'Hewan.php';
$hewan = new Hewan();
$data = $hewan->tampilData();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Petshop - Data Hewan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Daftar Hewan Petshop</h2>

<a href="tambah.php" class="btn">+ Tambah Hewan</a>

<table>
    <tr>
        <th>Gambar</th>
        <th>Nama Hewan</th>
        <th>Umur</th>
        <th>Makanan</th>
        <th>Harga Hewan</th>
        <th>Harga Obat</th>
        <th>Harga Salon</th>
    </tr>

    <?php while ($row = $data->fetch_assoc()): ?>
    <tr>
        <td><img src="images/<?= $row['gambar'] ?>" width="80"></td>
        <td><?= $row['nama_hewan'] ?></td>
        <td><?= $row['umur'] ?> Tahun</td>
        <td><?= $row['makanan'] ?></td>
        <td>Rp <?= number_format($row['harga_hewan'], 0, ',', '.') ?></td>
        <td>Rp <?= number_format($row['harga_obat'], 0, ',', '.') ?></td>
        <td>Rp <?= number_format($row['harga_salon'], 0, ',', '.') ?></td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
</html>