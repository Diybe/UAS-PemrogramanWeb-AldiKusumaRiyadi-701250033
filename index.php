<?php
require_once 'Kasir.php';

$daftarProduk = [
    new Produk("Beras 5kg", 70000),
    new Produk("Minyak 1L", 18000),
    new Produk("Gula 1kg", 17000),
];
$pesan = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kasir = new Kasir();

    foreach ($daftarProduk as $i => $produk) {
        $jumlah = (int) $_POST['jumlah'][$i];
        if ($jumlah > 0) {
            $kasir->tambahBarang($produk, $jumlah);
        }
    }

    $total = $kasir->hitungTotal();
    $diskon = $kasir->hitungDiskon($_POST['jenis']);
    $totalBayar = $total - $diskon;
    $bayar = (int) $_POST['bayar'];

    if ($total == 0) {
        $pesan = "Pilih minimal 1 barang.";
    } elseif ($bayar < $totalBayar) {
        $pesan = "Uang bayar kurang.";
    } else {
        $pesan = "Transaksi berhasil. Kembalian: Rp" . number_format($bayar - $totalBayar, 0, ',', '.');
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kasir Minimarket</title>
</head>
<body>
    <h2>Kasir Minimarket</h2>
        <p><?= $pesan ?></p>
    <form method="post">
        <?php foreach ($daftarProduk as $i => $produk): ?>
            <p>
                <?= $produk->getNama() ?> (Rp<?= number_format($produk->getHarga(), 0, ',', '.') ?>)
                <input type="number" name="jumlah[<?= $i ?>]" value="0" min="0">
            </p>
        <?php endforeach; ?>

        <p>Jenis pelanggan:
            <select name="jenis">
                <option value="umum">Umum</option>
                <option value="member">Member</option>
                <option value="vip">VIP</option>
            </select>
        </p>
        <p>Uang bayar: <input type="number" name="bayar" min="0" required></p>
        <button type="submit">Hitung</button>
    </form>
</body>
</html>