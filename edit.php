<?php
include 'config.php';
$kode = $_GET['kode'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM data_barang WHERE kd_brg='$kode'"));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

    <div class="container">
        <div class="card">
            <div class="card-body">
                <h2>Edit Data Barang</h2>
                <form method="POST">
                    <div class="mb-3">
                        <label>Kode Barang</label>
                        <input type="text" name="kd_brg" value="<?= $data['kd_brg'] ?>" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label>Nama Barang</label>
                        <input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Merk</label>
                        <input type="text" name="merk" value="<?= $data['merk'] ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Harga</label>
                        <input type="number" name="harga" value="<?= $data['harga'] ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" class="form-control" required>
                    </div>
                    <button type="submit" name="edit" class="btn btn-success">Update</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>

                <?php
                if (isset($_POST['edit'])) {
                    $nama = $_POST['nama'];
                    $harga = $_POST['harga'];
                    $merk = $_POST['merk'];
                    $jumlah = $_POST['jumlah'];

                    mysqli_query($koneksi, "UPDATE data_barang SET nama='$nama', harga='$harga', merk='$merk', jumlah='$jumlah' WHERE kd_brg='$kode'");
                    header("Location: index.php");
                }
                ?>
            </div>
        </div>

</body>

</html>