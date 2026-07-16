<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

// Ambil data penjualan
$data = mysqli_query($conn, "SELECT * FROM penjualan ORDER BY id DESC");

// Hitung total pendapatan
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total) AS total FROM penjualan"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h3>Laporan Penjualan</h3>
        </div>

        <div class="card-body">

            <h5 class="mb-3">
                Total Pendapatan :
                <b class="text-success">
                    Rp <?= number_format($total['total'] ?? 0); ?>
                </b>
            </h5>

            <table class="table table-bordered table-striped">

                <thead class="table-dark">

                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                <?php
                $no = 1;

                while($d = mysqli_fetch_assoc($data)){
                ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $d['tanggal']; ?></td>

                    <td><?= $d['barang']; ?></td>

                    <td>Rp <?= number_format($d['harga']); ?></td>

                    <td><?= $d['jumlah']; ?></td>

                    <td>Rp <?= number_format($d['total']); ?></td>

                    <td>

                        <a href="edit_penjualan.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <a href="hapus_penjualan.php?id=<?= $d['id']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                            Hapus
                        </a>

                    </td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

            <a href="index.php" class="btn btn-secondary">
                Dashboard
            </a>

            <button onclick="window.print()" class="btn btn-success">
                Cetak
            </button>

        </div>

    </div>

</div>

</body>
</html>