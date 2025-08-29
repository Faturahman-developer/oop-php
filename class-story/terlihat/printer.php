<?php
class printer {
public string $merek;
public string $tipe;
public string $warnatinta;

    public function menyala() : void {
        echo "printer" . $this->merek . " tipe " . " dinyalakan <br>";
    }

    public function mati() : void {
        echo "printer" . $this->merek . " dimatikan <br>";
    }

    public function cetak(string $dokumen) : void   {
        echo "printer " . $this->merek . " sedang mecetak dokumen " . $dokumen . "<br>";
    }
}

$printer1 = new printer();
$printer1->merek = "epson";
$printer1->tipe = "inkjet";
$printer1->warnatinta = "hitam";

$printer1->menyala();
$printer1->mati();
$printer1->cetak("laporan magang");
