<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $namaplnggn = $_POST['nama'];
    $menumakanan = $_POST['menu'];
    $jumlahporsi = $_POST['jumlah'];

    if ($menumakanan == "nasi goreng") {
        $hargamakanan = 20000;
    } elseif ($menumakanan == "mie ayam") {
        $hargamakanan = 15000;
    } elseif ($menumakanan == "soto") {
        $hargamakanan = 18000;
    } elseif ($menumakanan == "bakso") {
        $hargamakanan = 12000;
    } else {
        $hargamakanan = 0;
    }

    echo "Menu yang dipilih : ".$menumakanan."<br>";
    echo "Nama Pembeli : ".$namaplnggn."<br>";
    echo "Jumlah Porsi : ".$jumlahporsi."<br>";
    echo "Harga Makanan : Rp ".number_format($hargamakanan, 0, ',', '.') . "<br>";
    echo "Total Bayar : Rp ".number_format($hargamakanan * $jumlahporsi, 0, ',', '.') . "<br><br>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Makanan</title>
</head>
<body>
    <h2>Silahkan Pesan Makanan Anda</h2>
    <form method="post">
        <label>Nama Pembeli :</label>
        <input type="text" name="nama" required><br><br>

        <label>Menu Makanan :</label>
        <select name="menu" required>
            <option value="">--Pilih Menu Makanan--</option>
            <option value="nasi goreng">Nasi Goreng</option>
            <option value="mie ayam">Mie Ayam</option>
            <option value="soto">Soto</option>
            <option value="bakso">Bakso</option>
        </select><br><br>

        <label>Jumlah Porsi :</label>
        <input type="number" name="jumlah" min="1" required><br><br>

        <button type="submit">Pesan Makanan</button>
    </form>
</body>
</html>