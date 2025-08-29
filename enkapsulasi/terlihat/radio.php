<?php
class radio {
    private string $merek;
    private string $warna;
    private float $frekuensi;

    //setter merek
    public function setmerek(string $merek) : void {
        $this->merek = $merek;
    }
    //getter merek
    public function getmerek() : string {
        return $this->merek;
    }

    //setter warna
    public function setwarna(string $warna) : void {
        $this->warna = $warna;
    }
    //getter warna
    public function getwarna() : string {
        return $this->warna;
    }

    //setter frekuensi
    public function setfrekuensi(float $frekuensi) : void {
        $this->frekuensi = $frekuensi;
    }
    //getter frekuensi
    public function getfrekuensi() : float {
        return $this->frekuensi;
    }

    public function menyala(): void {
        echo "radio " . $this->getmerek() . " dinyalakan.<br>";
    }

    public function mati(): void {
        echo "radio " . $this->getmerek() . " dimatikan.<br>";
    }
}

$radio = new radio();
$radio->setmerek("sony");
$radio->setwarna("hitam");
$radio->setfrekuensi(85.9);

$radio->menyala();
$radio->setfrekuensi(101.2);
$radio->mati();