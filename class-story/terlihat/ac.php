<?php
class ac {
    public string $merek;
    public int $pk;
    public string $warna;

    public function menyala() : void {
        echo "ac " . $this->merek . " " . $this->pk . " pk berwarna " . $this->warna . " dinyalakan <br>";
    }
    
    public function mati () : void {
        echo "ac " . $this->merek . " dimatikan <br>";
    }

    public function atursuhu(int $suhu) : void {
        echo "suhu ac " . $this->merek . " diatur ke " . $suhu . " celcius <br?";
    }
}

$ac1 = new ac();
$ac1->merek = "daikin";
$ac1->pk = 1;
$ac1->warna = "putih";

$ac1->menyala();
$ac1->mati();
$ac1->atursuhu(18);


