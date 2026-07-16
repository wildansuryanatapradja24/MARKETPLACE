<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location:login.php");
    exit;
}

include "config/koneksi.php";

// Hitung jumlah barang
$qBarang = mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang");
$barang = mysqli_fetch_assoc($qBarang);

// Hitung jumlah transaksi
$qTransaksi = mysqli_query($conn, "SELECT COUNT(*) AS total FROM penjualan");
$transaksi = mysqli_fetch_assoc($qTransaksi);

// Hitung total pendapatan
$qPendapatan = mysqli_query($conn, "SELECT SUM(total) AS total FROM penjualan");
$pendapatan = mysqli_fetch_assoc($qPendapatan);

$totalPendapatan = $pendapatan['total'];
if ($totalPendapatan == NULL) {
    $totalPendapatan = 0;
}

$username = isset($_SESSION['username']) ? $_SESSION['username'] : "Admin";
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Minimarket Wildan </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand" href="#">
            Marketplace Wildan
        </a>

        <div>

            <span class="text-white me-3">
                Selamat Datang,
                <strong><?= $username; ?></strong>
            </span>

            <a href="logout.php" class="btn btn-light btn-sm">
                Logout
            </a>

        </div>

    </div>

</nav>

<div class="container mt-4">

    <div class="alert alert-info">

        <p class="mb-0">
            Dashboard
        </p>

    </div>

    <div class="row">

        <div class="col-md-4 mb-3">

            <div class="card bg-primary text-white shadow">

                <div class="card-body text-center">

                    <h1><?= $barang['total']; ?></h1>

                    <h5>Data Barang</h5>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card bg-success text-white shadow">

                <div class="card-body text-center">

                    <h1><?= $transaksi['total']; ?></h1>

                    <h5>Total Transaksi</h5>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card bg-warning shadow">

                <div class="card-body text-center">

                    <h4>
                        Rp <?= number_format($totalPendapatan); ?>
                    </h4>

                    <h5>Pendapatan</h5>

                </div>

            </div>

        </div>

    </div>

    <hr>

    <h4 class="mb-3">Menu Utama</h4>

    <div class="row">

        <div class="col-md-3 mb-3">

            <a href="barang.php" class="btn btn-primary w-100 p-4">

                📦<br><br>

                Data Barang

            </a>

        </div>

        <div class="col-md-3 mb-3">

            <a href="penjualan.php" class="btn btn-success w-100 p-4">

                💰<br><br>

                Penjualan

            </a>

        </div>

        <div class="col-md-3 mb-3">

            <a href="laporan.php" class="btn btn-warning w-100 p-4">

                📄<br><br>

                Laporan

            </a>

        </div>

        <div class="col-md-3 mb-3">

            <a href="logout.php" class="btn btn-danger w-100 p-4">

                🚪<br><br>

                Logout

            </a>

        </div>

    </div>

</div>

<footer class="text-center mt-5 mb-3 text-secondary">

    <hr>

    <p>
        © 2026 - Aplikasi Penjualan Minimarket
    </p>

</footer>

</body>
</html>