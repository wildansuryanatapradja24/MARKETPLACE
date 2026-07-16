<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location:login.php");
    exit;
}

include "config/koneksi.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Membuat kode barang otomatis
$query = mysqli_query($conn, "SELECT MAX(id) AS id FROM barang");
$row = mysqli_fetch_assoc($query);

$no = ($row['id'] == NULL) ? 1 : $row['id'] + 1;
$kode = "BR" . str_pad($no, 3, "0", STR_PAD_LEFT);

// Proses simpan
if (isset($_POST['simpan'])) {

    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $simpan = mysqli_query($conn, "INSERT INTO barang(kode,nama,harga,stok)
    VALUES('$kode','$nama','$harga','$stok')");

    if ($simpan) {
        echo "<script>
            alert('Data barang berhasil ditambahkan');
            window.location='barang.php';
        </script>";
        exit;
    } else {
        echo "<div class='alert alert-danger text-center'>
            Gagal menyimpan data!<br>
            " . mysqli_error($conn) . "
        </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h3>Tambah Barang</h3>

        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">Kode Barang</label>

                    <input
                        type="text"
                        class="form-control"
                        value="<?= $kode; ?>"
                        readonly>

                </div>

                <div class="mb-3">

                    <label class="form-label">Nama Barang</label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Harga</label>

                    <input
                        type="number"
                        name="harga"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Stok</label>

                    <input
                        type="number"
                        name="stok"
                        class="form-control"
                        required>

                </div>

                <button
                    type="submit"
                    name="simpan"
                    class="btn btn-primary">

                    Simpan

                </button>

                <a href="barang.php" class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>