<?php
class kipasangin {
    public string $merek;
    public int $ukuran;
    public string $warna;

    public function menyala() : void {
        echo "kipas angin " . $this->merek . " berukuran " . $this->ukuran . " inc berwarna " . $this->warna  . "<br>";
    }

    public function mati() : void    {
        echo "kipas angin " . $this->merek . " dimatikan <br>";
    }
}

$kipas1 = new kipasangin();
$kipas1->merek = "cosmos";
$kipas1->ukuran = "16";
$kipas1->warna = "putih";

$kipas1->menyala();
$kipas1->mati();


