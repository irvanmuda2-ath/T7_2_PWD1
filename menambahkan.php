<?php
require 'Hewan.php';
$hewan = new Hewan();

if (isset($_POST['submit'])) {
    $nama     = $_POST['nama_hewan'];
    $umur     = $_POST['umur'];
    $makanan  = $_POST['makanan'];
    $hargaH   = $_POST['harga_hewan'];
    $hargaO   = $_POST['harga_obat'];
    $hargaS   = $_POST['harga_salon'];

    $fileName = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    move_uploaded_file($tmp, "images/" . $fileName);

    $hewan->tambahData($fileName, $nama, $umur, $makanan, $hargaH, $hargaO, $hargaS);

    echo "<script>alert('Data berhasil ditambahkan'); window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Hewan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Tambah Data Hewan</h2>

<form action="" method="POST" enctype="multipart/form-data">

    <label>Gambar Hewan:</label><br>
    <input type="file" name="gambar" required><br><br>

    <label>Nama Hewan:</label><br>
    <input type="text" name="nama_hewan" required><br><br>

    <label>Umur Hewan:</label><br>
    <input type="number" name="umur" required><br><br>

    <label>Makanan Hewan:</label><br>
    <input type="text" name="makanan" required><br><br>

    <label>Harga Hewan:</label><br>
    <input type="number" name="harga_hewan" required><br><br>

    <label>Harga Obat:</label><br>
    <input type="number" name="harga_obat" required><br><br>

    <label>Harga Salon Hewan:</label><br>
    <input type="number" name="harga_salon" required><br><br>

    <button type="submit" name="submit">Simpan</button>

</form>

</body>
</html>