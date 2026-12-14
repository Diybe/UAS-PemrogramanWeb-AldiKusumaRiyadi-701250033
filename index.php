<?php
require_once 'Kasir.php';

$daftarProduk = [
    new Produk("Beras 5kg", 70000),
    new Produk("Minyak 1L", 18000),
    new Produk("Gula 1kg", 17000),
];

function rupiah($angka) {
    return "Rp" . number_format($angka, 0, ',', '.');
}

$pesan = "";
$berhasil = false;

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
        $pesan = "Uang bayar kurang. Total: " . rupiah($totalBayar);
    } else {
        $berhasil = true;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kasir Minimarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 600px;">
    <h2 class="mb-3">Kasir Minimarket</h2>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-danger"><?= $pesan ?></div>
    <?php endif; ?>

    <form method="post" class="card card-body mb-3">
        <?php foreach ($daftarProduk as $i => $produk): ?>
            <label><?= $produk->getNama() ?> (<?= rupiah($produk->getHarga()) ?>)</label>
            <input type="number" name="jumlah[<?= $i ?>]" value="0" min="0" class="form-control mb-2">
        <?php endforeach; ?>

        <label>Jenis pelanggan</label>
        <select name="jenis" class="form-select mb-2">
            <option value="umum">Umum</option>
            <option value="member">Member (diskon 5%)</option>
            <option value="vip">VIP (diskon 10%)</option>
        </select>

        <label>Uang bayar</label>
        <input type="number" name="bayar" min="0" class="form-control mb-3" required>

        <button type="submit" class="btn btn-primary">Hitung</button>
    </form>

    <?php if ($berhasil): ?>
        <div class="card card-body">
            <h4>Struk Belanja</h4>
            <table class="table">
                <tr><th>Barang</th><th>Jumlah</th><th>Subtotal</th></tr>
                <?php foreach ($kasir->getKeranjang() as $item): ?>
                    <tr>
                        <td><?= $item['produk']->getNama() ?></td>
                        <td><?= $item['jumlah'] ?></td>
                        <td><?= rupiah($item['produk']->getHarga() * $item['jumlah']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
            <p>Total: <?= rupiah($total) ?></p>
            <p>Diskon: <?= rupiah($diskon) ?></p>
            <p>Total bayar: <?= rupiah($totalBayar) ?></p>
            <p>Uang bayar: <?= rupiah($bayar) ?></p>
            <p><strong>Kembalian: <?= rupiah($bayar - $totalBayar) ?></strong></p>
        </div>
    <?php endif; ?>
</div>
</body>
</html>