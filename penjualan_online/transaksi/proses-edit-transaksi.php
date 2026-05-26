<?php
include("../koneksi.php");

if (isset($_POST['simpan'])) {

    $kode_transaksi = $_POST['kode_transaksi'];
    $kode_brg       = $_POST['kode_brg'];
    $nama           = $_POST['nama_brg'];
    $harga          = $_POST['harga'];
    $jumlah         = $_POST['jumlah'];
    $total          = $_POST['total_bayar'];
    $tanggal        = $_POST['tanggal'];

    $sql = "UPDATE transaksi SET
            kode_brg='$kode_brg',
            nama_brg='$nama',
            harga='$harga',
            jumlah='$jumlah',
            total_bayar='$total',
            tanggal='$tanggal'
            WHERE kode_transaksi='$kode_transaksi'";

    mysqli_query($db, $sql);
    header("Location: data-transaksi.php");

} else {
    die("Akses dilarang");
}
