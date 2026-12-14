<?php
require_once 'Kasir.php';

$daftarProduk = [
    new Produk("Beras 5kg", 70000),
    new Produk("Minyak 1L", 18000),
    new Produk("Gula 1kg", 17000),
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kasir Minimarket</title>
</head>
<body>
    <h2>Kasir Minimarket</h2>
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