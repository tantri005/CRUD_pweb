<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Transaksi</title>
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

    <!--konten transaksi-->
    <div class="content">
        <div class="card" style="max-width: 800px; margin:auto;">
            <div class="card-body">
                <h4 class="card-title mb-5">Tambah Transaksi</h4>
                <?php
                include 'config.php';

                error_reporting(E_ALL & ~E_NOTICE);

                if (isset($_POST['simpan'])) {

                    $kd_transaksi = $_POST['kd_transaksi'];
                    $kd_brg = $_POST['kd_brg'];
                    //$sub_total = $_POST['sub_total'];
                    $jumlah = $_POST['jumlah'];


                    $cari_harga = mysqli_query($koneksi, "SELECT * FROM data_barang WHERE kd_brg='$kd_brg'");
                    $ada = mysqli_fetch_array($cari_harga);
                    $harga = $ada['harga'];
                    $stokawal = $ada['jumlah'];
                    $stok_baru = $stokawal - $jumlah;
                    $sub_total = $jumlah * $harga;

                    //SELECT `kd_transaksi`, `kode_brg`, `jumlah`, `sub_total` FROM `transaksi` WHERE 1
                
                    $cek = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE kd_transaksi ='$kd_transaksi'");
                    if (mysqli_num_rows($cek) > 0) {
                        echo "Data transaksi dengan $kd_transaksi sudah terpakai";
                    } else {

                        $tambah = "INSERT INTO transaksi VALUES ('$kd_transaksi','$kd_brg','$jumlah','$sub_total')";

                        $insert = mysqli_query($koneksi, $tambah);

                        $update_stok = "UPDATE data_barang SET  jumlah='$stok_baru' WHERE kd_brg='$kd_brg'";
                        $update = mysqli_query($koneksi, $update_stok);
                        // Redirect ke halaman form-transaksi.php
                        header("Location: form-transaksi.php");
                    }
                }
                ?>

                <!-- Vertical Form -->
                <form class="row g-3" action="" method="post">
                    <div class="col-9">
                        <label for="inputName" class="form-label">Kode Transaksi</label>
                        <input type="text" name="kd_transaksi" class="form-control" id="">
                    </div>

                    <div class="col-9">
                        <label for="inputNik" class="form-label">Kode Barang</label>
                        <input type="text" name="kd_brg" class="form-control" id="">
                    </div>



                    <div class="col-9">
                        <label for="inputNik" class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" id="">
                    </div>


                    <div class="text-center">
                        <button type="submit" name="simpan" a href="form-transaksi.php" class="btn btn-success">Simpan
                            Transaksi</button>
                        <a href="index.php" class="btn btn-secondary">Kembali</a>
                    </div>
                </form><!-- Vertical Form -->

</body>

</html>