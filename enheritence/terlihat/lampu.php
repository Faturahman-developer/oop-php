<?php
class Lampu {
    protected string $merek;
    protected int $watt;
    protected string $warna;

    // setter & getter merek
    public function setMerek(string $merek) : void {
        $this->merek = $merek;
    }
    public function getMerek() : string {
        return $this->merek;
    }

    // setter & getter watt
    public function setWatt(int $watt) : void {
        if ($watt <= 0) {
            echo "Watt lampu harus lebih dari 0<br>";
        } else {
            $this->watt = $watt;
        }
    }
    public function getWatt() : int {
        return $this->watt;
    }

    // setter & getter warna
    public function setWarna(string $warna) : void {
        $this->warna = $warna;
    }
    public function getWarna() : string {
        return $this->warna;
    }

    // metode
    public function menyala() : void {
        echo "{$this->merek} {$this->watt} watt berwarna {$this->warna} sedang menyala<br>";
    }

    public function mati() : void {
        echo "{$this->merek} dimatikan<br>";
    }
}

class LampuLED extends Lampu {
    private int $umur;

    // setter & getter umur
    public function setUmur(int $umur): void {
        $this->umur = $umur;
    }
    public function getUmur(): int {
        return $this->umur;
    }

    // metode
    public function aturKecerahan(int $level) : void {
        echo "{$this->merek} lampu LED diatur ke kecerahan {$level}%<br>";
    }

    public function infoUmur(): void {
        echo "{$this->merek} lampu LED memiliki umur {$this->umur} jam<br>";
    }
}

class LampuHematEnergi extends Lampu {
    public function hematEnergi(): void {
        echo "{$this->merek} lampu hemat energi hanya memakai {$this->watt} watt<br>";
    }
}

//Lampu LED
$lampu1 = new LampuLED();
$lampu1->setMerek("Philips");
$lampu1->setWatt(10);
$lampu1->setWarna("Putih");
$lampu1->setUmur(15000);

$lampu1->menyala();
$lampu1->aturKecerahan(80);
$lampu1->infoUmur();
$lampu1->mati();

echo "<hr>";

//Lampu Hemat Energi
$lampu2 = new LampuHematEnergi();
$lampu2->setMerek("Panasonic");
$lampu2->setWatt(15);
$lampu2->setWarna("Kuning");

$lampu2->menyala();
$lampu2->hematEnergi();
$lampu2->mati();
