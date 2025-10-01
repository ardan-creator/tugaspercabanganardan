<?php
if ($_SERVER['REQUEST_METHOD'] ==  'POST') {
    $nama = $_POST['nama'];
    $jenislapangan = $_POST['jenis'];
    $lamasewa = $_POST['jumlah'];
    $diskon = 0;
    $total = 0;

    if ($jenislapangan == "futsal") {
        $hargasewa = 100000;
    } elseif ($jenislapangan == "basket") {
        $hargasewa = 80000;
    } elseif ($jenislapangan == "badminton") {
        $hargasewa = 50000;
    } else {
        $hargasewa = 0;
    }


    if($lamasewa >= 5) {
        $diskon = 0.1 * ($hargasewa * $lamasewa);
    }
    $total = $hargasewa * $lamasewa;
    $total_bayar = $total - $diskon;

    echo "Jenis lapangan yang dipilih : ".$jenislapangan."<br>";
    echo "Nama Penyewa : ".$nama."<br>";
    echo "Lama Sewa (jam) : ".$lamasewa."<br>";
    echo "Harga Sewa per jam : Rp ".number_format($hargasewa, 0, ',', '.') . "<br>";
    echo "Total Bayar : Rp ".number_format($total, 0, ',', '.') . "<br>";
    echo "Diskon : Rp ".number_format($diskon, 0, ',', '.') . "<br>";
    echo "Total Bayar Setelah Diskon : Rp ".number_format($total_bayar, 0, ',', '.') . "<br><br>";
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
    <h2>Sewa Lapangan Olahraga</h2>
    <form method="post">
        <label>Nama Penyewa:</label>
        <input type="text" name="nama" required><br><br>

        <label>Jenis Lapangan:</label>
        <select name="jenis" required>
            <option value="">--Pilih Jenis Lapangan--</option>
            <option value="futsal">Futsal</option>
            <option value="basket">Basket</option>
            <option value="badminton">Badminton</option>
        </select><br><br>

        <label>Lama Sewa (jam):</label>
        <input type="number" name="jumlah" min="1" required><br><br>

        <button type="submit">Sewa Lapangan</button>
    </form>
</body>
</html>