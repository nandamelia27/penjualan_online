<?php
include("../koneksi.php");

$sql = "SELECT * FROM barang";
$result = mysqli_query($db, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tambah Transaksi</title>
</head>
<body>

<header>
    <h3>Form Tambah Transaksi</h3>
</header>

<form action="proses-tambah-transaksi.php" method="post">
<fieldset>

<p>
    <label for="kode_trx">Kode Transaksi: </label>
    <input type="text" name="kode_transaksi" required>
</p>

<p>
    <label for="kode_brg">Kode Barang: </label>
    <select name="kode_brg" id="kode_brg" required>
        <option value="" disabled selected>--- Pilih Barang ---</option>
        <?php
        while($barang = mysqli_fetch_array($result)){
            echo "<option value='".$barang['kode_brg']."'
            data-nama='".$barang['nama_brg']."'
            data-harga='".$barang['harga']."'>
            ".$barang['kode_brg']." - ".$barang['nama_brg']."
            </option>";
        }
        ?>
    </select>
</p>

<p>
    <label>Nama Barang:</label>
    <input type="text" name="nama_brg" id="nama_brg" readonly>
</p>

<p>
    <label>Harga:</label>
    <input type="number" name="harga" id="harga" readonly>
</p>

<p>
    <label>Jumlah:</label>
    <input type="number" name="jumlah" id="jumlah" required>
</p>

<p>
    <label>Total Bayar:</label>
    <input type="number" name="total_bayar" id="total_bayar" readonly>
</p>

<p>
    <label>Tanggal:</label>
    <input type="date" name="tanggal" required>
</p>

<p>
    <input type="submit" name="simpan" value="Simpan">
</p>

</fieldset>
</form>

<script>
const kodeBarang = document.getElementById("kode_brg");
const namaBarang = document.getElementById("nama_brg");
const harga = document.getElementById("harga");
const jumlah = document.getElementById("jumlah");
const totalBayar = document.getElementById("total_bayar");

kodeBarang.addEventListener("change", function(){
    let selected = this.options[this.selectedIndex];
    namaBarang.value = selected.getAttribute("data-nama");
    harga.value = selected.getAttribute("data-harga");
    hitungTotal();
});

jumlah.addEventListener("input", hitungTotal);

function hitungTotal(){
    let hrg = harga.value || 0;
    let jml = jumlah.value || 0;
    totalBayar.value = hrg * jml;
}
</script>

</body>
</html>
