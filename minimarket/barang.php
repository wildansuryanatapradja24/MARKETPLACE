<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location:login.php");
    exit;
}

include "config/koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM barang");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<title>Data Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand" href="index.php">
MINIMARKET
</a>

<a href="logout.php" class="btn btn-light">
Logout
</a>

</div>

</nav>

<div class="container mt-4">

<div class="d-flex justify-content-between mb-3">

<h3>Data Barang</h3>

<a href="tambah_barang.php" class="btn btn-success">
+ Tambah Barang
</a>

</div>

<table class="table table-bordered table-striped">

<thead class="table-primary">

<tr>

<th>No</th>
<th>Kode</th>
<th>Nama Barang</th>
<th>Harga</th>
<th>Stok</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($d=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['kode'] ?></td>

<td><?= $d['nama'] ?></td>

<td>Rp <?= number_format($d['harga']) ?></td>

<td><?= $d['stok'] ?></td>

<td>

<a href="edit_barang.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">

Edit

</a>

<a href="hapus_barang.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm"
onclick="return confirm('Hapus barang?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>