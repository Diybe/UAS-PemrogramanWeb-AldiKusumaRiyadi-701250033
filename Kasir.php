<?php
require_once 'Produk.php';

class Kasir {
    private $keranjang = [];   // menampung belanjaan

    public function tambahBarang(Produk $produk, $jumlah) {
        $this->keranjang[] = [
            'produk' => $produk,
            'jumlah' => $jumlah
        ];
    }

    public function getKeranjang() {
        return $this->keranjang;
    }

    public function hitungTotal() {
        $total = 0;
        foreach ($this->keranjang as $item) {
            $total += $item['produk']->getHarga() * $item['jumlah'];
        }
        return $total;
    }
}