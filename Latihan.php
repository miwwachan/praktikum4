<?php
class Buku {
    public $judul;
    public $penulis;
    
    public function __construct($judul,$penulis){
        $this->judul = "pelangi";
        $this->penulis = "Dera Anatasa";
    }
    public function tampilkanData(){
        echo "Judul: ".$this->judul."<br>";
        echo "Penulis: ".$this->penulis;
    }
}
$buku1 = new Buku(
    "pelangi",
    "Dera Anatasa"
);
$buku1->tampilkanData();
?>