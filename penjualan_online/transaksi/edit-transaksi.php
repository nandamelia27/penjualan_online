<?php
include("../koneksi.php");

if(!isset($_GET['kode_transaksi'])){
    header('Location: data-transaksi.php');
}
$kode = $_GET['kode_transaksi'];

$sql ="SELECT * FROM transaksi WHERE kode_transaksi='$kode'";
$query = mysqli_query($db, $sql);
$transaksi = mysqli_fetch_assoc($query);
if(mysqli_num_rows($query)<1){
    die("data tidak ditemukan...");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Edit Transaksi</title>
</head>
<body>
    <header>
        <h3>Form Edit Transaksi</h3>
    <form action="proses-edit-transaksi.php" method="post">
       <fieldset>
        <input type="hidden" name="kode_transaksi" value="<?php echo $transaksi['kode_transaksi']?>"/>
        <p>
            <label for="kode_transaksi">Kode Transaksi: </label> 
            <input type="text" name="kode_transaksi" value="<?php echo $transaksi['kode_transaksi'] ?>" />
        </p>
        <p>
            <label for="kode_brg">Kode Barang: </label>
            <input type="text" name="kode_brg" value="<?php echo $transaksi['kode_brg'] ?>" />
        </p>
        <p>
            <label for="nama_brg">Nama Barang: </label>
            <input type="text" name="nama_brg" value="<?php echo $transaksi['nama_brg'] ?>" />
        </p>
        <p>
            <label for="harga">Harga: </label>
            <input type="number" name="harga" value="<?php echo $transaksi['harga'] ?>" />
        </p>
        <p>
            <label for="jumlah">Jumlah: </label>
            <input type="number" name="jumlah" value="<?php echo $transaksi['jumlah'] ?>" />
        </p>
         <p>
            <label for="total_bayar">Total Bayar: </label>
            <input type="number" name="total_bayar" value="<?php echo $transaksi['total_bayar'] ?>" />
        </p>
         <p>
            <label for="tanggal">Tanggal: </label>
            <input type="date" name="tanggal" value="<?php echo $transaksi['tanggal'] ?>" />
        </p>
        <p>
            <input type="submit" value= "simpan" name="simpan">
        </p>
        </fieldset>
    </form>
</body>
</html>