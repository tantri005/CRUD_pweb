<?php
include 'config.php';

// Pastikan parameter kode ada
if (isset($_GET['kode'])) {
    $kode = mysqli_real_escape_string($koneksi, $_GET['kode']);

    // Eksekusi query hapus
    mysqli_query($koneksi, "DELETE FROM data_barang WHERE kd_brg='$kode'");

    // Redirect kembali ke index dengan pesan sukses
    header("Location: index.php?status=deleted");
    exit;
} else {
    // Kalau tidak ada kode, balik ke index
    header("Location: index.php");
    exit;
}
?>