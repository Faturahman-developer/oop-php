<?php
class Radio {
    protected string $merek;
    protected string $warna;
    protected float $frekuensi;

    // setter & getter merek
    public function setMerek(string $merek) : void {
        $this->merek = $merek;
    }
    public function getMerek() : string {
        return $this->merek;
    }

    // setter & getter warna
    public function setWarna(string $warna) : void {
        $this->warna = $warna;
    }
    public function getWarna() : string {
        return $this->warna;
    }

    // setter & getter frekuensi
    public function setFrekuensi(float $frekuensi) : void {
        $this->frekuensi = $frekuensi;
    }
    public function getFrekuensi() : float {
        return $this->frekuensi;
    }

    // metode umum
    public function menyala() : void {
        echo "Radio {$this->merek} berwarna {$this->warna} dinyalakan pada frekuensi {$this->frekuensi} MHz<br>";
    }

    public function mati() : void {
        echo "Radio {$this->merek} dimatikan<br>";
    }
}

class RadioDigital extends Radio {
    private bool $bluetooth;

    // setter & getter bluetooth
    public function setBluetooth(bool $bluetooth) : void {
        $this->bluetooth = $bluetooth;
    }
    public function getBluetooth() : bool {
        return $this->bluetooth;
    }

    // metode khusus
    public function connectBluetooth() : void {
        if ($this->bluetooth) {
            echo "Radio {$this->merek} berhasil terhubung dengan perangkat via Bluetooth<br>";
        } else {
            echo "Radio {$this->merek} tidak mendukung fitur Bluetooth<br>";
        }
    }
}

//radio digital
$radio1 = new RadioDigital();
$radio1->setMerek("Sony");
$radio1->setWarna("Hitam");
$radio1->setFrekuensi(101.2);
$radio1->setBluetooth(true);

$radio1->menyala();
$radio1->connectBluetooth();
$radio1->mati();
