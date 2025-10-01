<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $jenislayanan = $_POST['jenis'];
    $jumlah = $_POST['jumlah'];

    if ($jenislayanan == "Laundry Kiloan") {
        $hargalayanan = 7000;
    } elseif ($jenislayanan == "Laundry Express") {
        $hargalayanan = 10000;
    } elseif ($jenislayanan == "Laundry Satuan") {
        $hargalayanan = 5000;
    } else {
        $hargalayanan = 0;
    }
    $total = $hargalayanan * $jumlah;
    echo "Jenis layanan yang dipilih : ".$jenislayanan."<br>";
    echo "Nama Pelanggan : ".$nama."<br>";
    echo "Jumlah (kg/pcs) : ".$jumlah."<br>";
    echo "Harga Layanan : Rp ".number_format($hargalayanan, 0, ',', '.') . "<br>";
    echo "Total Bayar : Rp ".number_format($total, 0, ',', '.') . "<br><br>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Silahkan Pilih Layanan Laundry Anda</h2>
    <form method="post">
        <label>Nama Pelanggan :</label>
        <input type="text" name="nama" required><br><br>

        <label>Jenis Layanan :</label>
        <select name="jenis" required>
            <option value="">--Pilih Jenis Layanan--</option>
            <option value="Laundry Kiloan">Laundry Kiloan</option>
            <option value="Laundry Express">Laundry Express</option>
            <option value="Laundry Satuan">Laundry Satuan</option>
        </select><br><br>

        <label>Jumlah (kg/pcs) :</label>
        <input type="number" name="jumlah" min="1" required><br><br>

        <button type="submit">Pesan Layanan</button>
    </form>
</body>
</html>