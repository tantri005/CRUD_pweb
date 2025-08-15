<?php
include 'config.php';

// Ambil data transaksi + join ke tabel barang
$sql = "SELECT t.kd_transaksi, t.kd_brg, b.nama, b.harga, t.jumlah, (b.harga * t.jumlah) AS total
        FROM transaksi t
        INNER JOIN data_barang b ON t.kd_brg = b.kd_brg";
$transaksi = mysqli_query($koneksi, $sql);
?>
<!DOCTYPE html>
<html>


<head>
    <title>Hasil Transaksi</title>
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

    </head>

    <!-- Konten utama -->
    <div class="content">
        <div class="container mt-4">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4>Hasil Transaksi</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Kode Transaksi</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($transaksi)): ?>
                                <tr>
                                    <td><?= $row['kd_transaksi'] ?></td>
                                    <td><?= $row['kd_brg'] ?></td>
                                    <td><?= $row['nama'] ?></td>
                                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                    <td><?= $row['jumlah'] ?></td>
                                    <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>

                    <!-- Tombol kembali di pojok kanan -->
                    <div class="d-flex justify-content-end">
                        <a href="index.php" class="btn btn-secondary mt-3">Kembali</a>
                    </div>
                </div>
            </div>
</body>

</html>