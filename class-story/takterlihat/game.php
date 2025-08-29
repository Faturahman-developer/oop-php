<?php
class game {
    public string $nama;
    public int $jumlahPemain;
    public int $level;

    public function dimainkan(): void {
        echo "game " . $this->nama . " sedang dimainkan oleh " . $this->jumlahPemain . " pemain di level " . $this->level . ".<br>";
    }

    public function dipause(): void {
        echo "game " . $this->nama . " dipause di level " . $this->level . ".<br>";
    }

    public function disave(): void {
        echo "game " . $this->nama . " telah disimpan di level " . $this->level . ".<br>";
    }
}

$game1 = new game();
$game1->nama = "mobile legend";
$game1->jumlahPemain = 1;
$game1->level = 5;

$game1->dimainkan();
$game1->dipause();
$game1->disave();
?>
