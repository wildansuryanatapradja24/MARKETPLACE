<?php
session_start();
include "config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location:login.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM barang WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    mysqli_query($conn,"UPDATE barang SET
        kode='$kode',
        nama='$nama',
        harga='$harga',
        stok='$stok'
        WHERE id='$id'
    ");

    header("Location:barang.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h3>Edit Barang</h3>

<form method="POST">

<div class="mb-3">
<label>Kode Barang</label>
<input type="text" class="form-control" name="kode" value="<?= $d['kode']; ?>" required>
</div>

<div class="mb-3">
<label>Nama Barang</label>
<input type="text" class="form-control" name="nama" value="<?= $d['nama']; ?>" required>
</div>

<div class="mb-3">
<label>Harga</label>
<input type="number" class="form-control" name="harga" value="<?= $d['harga']; ?>" required>
</div>

<div class="mb-3">
<label>Stok</label>
<input type="number" class="form-control" name="stok" value="<?= $d['stok']; ?>" required>
</div>

<button class="btn btn-primary" name="update">Update</button>

<a href="barang.php" class="btn btn-secondary">Kembali</a>

</form>

</div>

</body>
</html>