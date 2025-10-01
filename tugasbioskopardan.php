<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $jenisfilm = $_POST['jenis'];
    $jumlahtiket = $_POST['jumlah'];

    if ($jenisfilm == "2D") {
        $hargatiket = 40000;
    } elseif ($jenisfilm == "3D") {
        $hargatiket = 60000;
    } elseif ($jenisfilm == "IMAX") {
        $hargatiket = 100000;
    } else {
        $hargatiket = 0;
    }

    echo "Jenis film yang dipilih : ".$jenisfilm."<br>";
    echo "Nama Pembeli : ".$nama."<br>";
    echo "Jumlah Tiket : ".$jumlahtiket."<br>";
    echo "Harga Tiket : Rp".number_format($hargatiket, 0, ',', '.') . "<br>";
    echo "Total Bayar : Rp".number_format($hargatiket * $jumlahtiket, 0, ',', '.') . "<br><br>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Tiket Bioskop</title>
</head>
<body>
    <h2>Silahkan Pesan Tiket Bioskop Anda</h2>
    <form method="post">
        <label>Nama Pembeli :</label>
        <input style="text-align: center;" type="text" name="nama" required><br><br>

        <label>Jenis Film :</label>
        <select name="jenis" required>
            <option value="">--Pilih Jenis Film--</option>
            <option value="2D">2D</option>
            <option value="3D">3D</option>
            <option value="IMAX">IMAX</option>
        </select><br><br>

        <label>Jumlah Tiket :</label>
        <input type="number" name="jumlah" min="1" required><br><br>

        <button type="submit">Pesan Tiket</button>
    </form>
</body>
</html>