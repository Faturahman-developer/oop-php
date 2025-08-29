<?php
class printer {
private string $merek;
private string $tipe;
private string $warnatinta;

    //setter merek
    public function setmerek(string $merek) : void {
        $this->merek = $merek;
    }
    //getter merek
    public function getmerek() : string {
        return $this->merek;
    }

    //setter tipe
    public function settipe(string $tipe) : void {
        $this->tipe = $tipe;
    }
    //getter tipe
    public function gettipe() : string {
        return $this->tipe;
    }

    //setter warna tinta
    public function setwarnatinta(string $warnatinta) : void {
        $this->warnatinta = $warnatinta;
    }
    //getter warna tinta
    public function getwarnatinta() : string {
        return $this->warnatinta;
    }

    public function menyala() : void {
        echo "printer" . $this->getmerek() . " tipe " . " dinyalakan <br>";
    }

    public function mati() : void {
        echo "printer" . $this->getmerek() . " dimatikan <br>";
    }

    public function cetak(string $dokumen) : void   {
        echo "printer " . $this->getmerek() . " sedang mecetak dokumen " . $dokumen . "<br>";
    }
}

$printer1 = new printer();
$printer1->setmerek("espon");
$printer1->settipe("inject");
$printer1->setwarnatinta("hitam");

$printer1->menyala();
$printer1->mati();
$printer1->cetak("laporan magang");
