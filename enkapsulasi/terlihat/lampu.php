<?php
class lampu {
    private string $merek;
    private int $watt;
    private string $warna;

    //setter merek
    public function setmerek(string $merek) : void {
        $this->merek = $merek;
    }
    //getter merek
    public function getmerek() : string {
        return $this->merek;
    }

    //setter wat
    public function setwatt(int $watt) : void {
        if ($watt <= 0) {
            echo "watt lampu harus lebih dari 0";
        }else {
            $this->watt = $watt;
        }
    }
    //getter watt
    public function getwatt() : int {
        return $this->watt;
    }

    //setter warna
    public function setwarna(string $warna) : void {
        $this->warna = $warna;
    }
    //getter warna
    public function getwarna() : string {
        return $this->warna;
    }

    public function menyala() : void {
        echo "lampu " . $this->getmerek() . " " . $this->getwatt() . " watt berwarna " . $this->getwarna() . " dinyalakan <br>";
    }

    public function mati() : void {
        echo "lampu " . $this->getmerek() . " matikan <br>";
    }

    public function aturkecerahan(int $level) : void {
        echo "kecerahan lampu " . $this->getmerek() . " diatur ke " .  $level . "% <br>";
    }
} 

$lampu1 = new lampu();
$lampu1->setmerek("philips");
$lampu1->setwatt(10);
$lampu1->setwarna("putih");

$lampu1->menyala();
$lampu1->mati();
$lampu1->aturkecerahan(10);

