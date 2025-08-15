<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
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

        <hr style="background-color:white;"> <!-- Ini untuk garis panjang, sebagai pemisah-->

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




    <!-- Konten -->
    <div class="content">
        <div class="container">
            <div class="card">
                <div class="card-body">
                    <h2 class="mb-4">Data Barang</h2>
                    <a href="tambah.php" class="btn btn-primary mb-3">Tambah Data</a>

                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Kode Barang</th>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th>Merk</th>
                                <th>Jumlah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = mysqli_query($koneksi, "SELECT * FROM data_barang");
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                    <td>{$row['kd_brg']}</td>
                                    <td>{$row['nama']}</td>
                                    <td>{$row['harga']}</td>
                                    <td>{$row['merk']}</td>
                                    <td>{$row['jumlah']}</td>
                                    <td>
                                        <a href='edit.php?kode={$row['kd_brg']}' class='btn btn-warning btn-sm'>Edit</a>
                                        <a href='hapus.php?kode={$row['kd_brg']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>
                                    </td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>

</html>