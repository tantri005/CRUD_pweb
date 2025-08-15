<?php
include 'config.php';

if (isset($_POST['tambah'])) {
    // Ambil dan filter input
    $kode = mysqli_real_escape_string($koneksi, $_POST['kode_brg']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_brg']);
    $merk = mysqli_real_escape_string($koneksi, $_POST['merk']);
    $harga = (int) $_POST['harga'];
    $jumlah = (int) $_POST['jumlah'];

    // Validasi harga dan jumlah agar positif
    if ($harga > 0 && $jumlah > 0) {
        $sql = "INSERT INTO data_barang (kd_brg, nama, harga, merk, jumlah) 
                VALUES ('$kode', '$nama', $harga, '$merk', $jumlah)";
        mysqli_query($koneksi, $sql);

        header("Location: index.php");
        exit;
    } else {
        $error = "Harga dan jumlah harus lebih besar dari 0.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            font-family: Arial, sans-serif;
        }

        /* Sidebar style */
        .sidebar {
            width: 220px;
            height: 100vh;
            background-color: #343a40;
            padding-top: 20px;
            position: fixed;
            left: 0;
            top: 0;
            color: white;
        }

        .sidebar .menu-item {
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .sidebar .menu-item:hover {
            background-color: #495057;
        }

        .sidebar .arrow {
            transition: transform 0.3s;
        }

        .sidebar .arrow.open {
            transform: rotate(90deg);
        }

        /* Submenu */
        .submenu {
            display: none;
            background-color: #3f474e;
        }

        .submenu a {
            display: block;
            padding: 8px 40px;
            font-size: 14px;
            color: #ddd;
            text-decoration: none;
        }

        .submenu a:hover {
            background-color: #495057;
        }

        /* Konten di sebelah kanan sidebar */
        .content {
            margin-left: 220px;
            padding: 20px;
            width: 100%;
        }
    </style>
    <script>
        function toggleSubmenu(id, arrowId) {
            var submenu = document.getElementById(id);
            var arrow = document.getElementById(arrowId);
            var isOpen = submenu.style.display === "block";
            submenu.style.display = isOpen ? "none" : "block";
            arrow.classList.toggle("open", !isOpen);
        }
    </script>
</head>


<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="px-3">Toko Skincare</h4>
        <hr style="background-color:white;">

        <!-- Menu Barang -->
        <div class="menu-item">
            <a href="index.php" style="flex:1; text-decoration:none; color:white;">Barang</a>
            <span class="arrow" id="arrowBarang" onclick="toggleSubmenu('barangMenu', 'arrowBarang')">▶</span>
        </div>
        <div id="barangMenu" class="submenu">
            <a href="tambah.php">Tambah Barang</a>
        </div>

        <hr style="background-color:white;">

        <!-- Menu Transaksi -->
        <div class="menu-item">
            <a href="form-transaksi.php" style="flex:1; text-decoration:none; color:white;">Transaksi</a>
            <span class="arrow" id="arrowTransaksi" onclick="toggleSubmenu('transaksiMenu', 'arrowTransaksi')">▶</span>
        </div>
        <div id="transaksiMenu" class="submenu">
            <a href="tambahtransaksi.php">Tambah Transaksi</a>
        </div>

        <hr style="background-color:white;">
    </div>


    <!-- Konten utama -->
    <div class="content">
        <div class="container">
            <div class="card">
                <div class="card-body">
                    <h2 class="mb-4">Tambah Data Barang</h2>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" name="kode_brg" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama_brg" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Merk</label>
                            <input type="text" name="merk" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" name="harga" class="form-control" required min="1">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" required min="1">
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" name="tambah" class="btn btn-success mt-3 me-2">Simpan</button>

                            <a href="index.php" class="btn btn-secondary mt-3">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
</body>

</html>