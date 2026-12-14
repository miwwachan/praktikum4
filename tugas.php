<?php

class DataProduk {

    public $kode;
    public $nama;
    public $harga;
    public $stok;

    public function __construct($kode, $nama, $harga, $stok) {

        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;

    }

    public function tampilkanData() {

        echo "Kode: " . $this->kode . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Harga: " . $this->harga . "<br>";
        echo "Stok: " . $this->stok;

    }

}

$produk1 = new DataProduk(
    "P001",
    "Laptop",       
    7000000,
    10
);

$produk1->tampilkanData();

?>
