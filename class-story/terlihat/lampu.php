<?php
class lampu {
    public string $merek;
    public int $watt;
    public string $warna;

    public function menyala() : void {
        echo "lampu " . $this->merek . " " . $this->watt . " watt berwarna " . $this->warna . " dinyalakan <br>";
    }

    public function mati() : void {
        echo "lampu " . $this->merek . " matikan <br>";
    }

    public function aturkecerahan(int $level) : void {
        echo "kecerahan lampu " . $this->merek . " diatur ke " .  $level . "% <br>";
    }
} 

$lampu1 = new lampu();
$lampu1->merek = "philips";
$lampu1->watt = 10;
$lampu1->warna = "putih";

$lampu1->menyala();
$lampu1->mati();
$lampu1->aturkecerahan(10);

