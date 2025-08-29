<?php
class mesincuci {
    public string $merek;
    public int $kapasitas;
    public string $tipe;

    public function menyala(): void {
        echo "mesin cuci " . $this->merek . " dinyalakan.<br>";
    }

    public function mulaicuci(): void {
        echo "mesin cuci " . $this->merek . " dengan kapasitas " . $this->kapasitas . "kg sedang mencuci pakaian.<br>";
    }

    public function mati(): void {
        echo "mesin cuci " . $this->merek . " dimatikan.<br>";
    }
}

$mesin = new mesincuci();
$mesin->merek = "lg";
$mesin->kapasitas = 7;
$mesin->tipe = "front load";

$mesin->menyala();
$mesin->mulaicuci();
$mesin->mati();