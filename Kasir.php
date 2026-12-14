<?php
require_once 'Produk.php';

class Kasir {
    private $keranjang = [];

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

    public function hitungDiskon($jenis) {
        switch ($jenis) {
            case 'vip':
                $persen = 10;
                break;
            case 'member':
                $persen = 5;
                break;
            default:
                $persen = 0;
        }
        return $this->hitungTotal() * $persen / 100;
    }
}