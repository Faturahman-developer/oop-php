<?php
class Motor {
    protected string $merek;
    protected string $warna;
    protected int $cc;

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

    // setter & getter cc
    public function setCc(int $cc) : void {
        if ($cc <= 0) {
            echo "CC motor harus lebih dari 0<br>";
        } else {
            $this->cc = $cc;
        }
    }
    public function getCc() : int {
        return $this->cc;
    }

    // metode
    public function nyalakan() : void {
        echo "{$this->merek} berwarna {$this->warna} dengan mesin {$this->cc}cc sedang dinyalakan<br>";
    }

    public function ngelakson() : void {
        echo "{$this->merek} membunyikan klakson: telolet!<br>";
    }

    public function berbelok(string $arah) : void {
        echo "{$this->merek} berbelok ke arah {$arah}<br>";
    }
}

class MotorSport extends Motor {
    private int $kecepatanMaks;

    // setter & getter kecepatanMaks
    public function setKecepatanMaks(int $kecepatan) : void {
        $this->kecepatanMaks = $kecepatan;
    }
    public function getKecepatanMaks() : int {
        return $this->kecepatanMaks;
    }

    // metode
    public function turbo() : void {
        echo "{$this->merek} mengaktifkan turbo! Kecepatan maksimum {$this->kecepatanMaks} km/jam<br>";
    }
}

class MotorMatic extends Motor {
    private int $kapasitasBagasi;

    // setter & getter kapasitasBagasi
    public function setKapasitasBagasi(int $kapasitas) : void {
        $this->kapasitasBagasi = $kapasitas;
    }
    public function getKapasitasBagasi() : int {
        return $this->kapasitasBagasi;
    }

    // metode khusus
    public function isiBagasi(string $barang) : void {
        echo "{$this->merek} menyimpan {$barang} di dalam bagasi berkapasitas {$this->kapasitasBagasi} liter<br>";
    }
}

//motor sport
$motor1 = new MotorSport();
$motor1->setMerek("Honda CBR");
$motor1->setWarna("Merah");
$motor1->setCc(250);
$motor1->setKecepatanMaks(220);

$motor1->nyalakan();
$motor1->ngelakson();
$motor1->berbelok("kanan");
$motor1->turbo();

echo "<hr>";

//motor matic
$motor2 = new MotorMatic();
$motor2->setMerek("Yamaha NMAX");
$motor2->setWarna("Hitam");
$motor2->setCc(155);
$motor2->setKapasitasBagasi(24);

$motor2->nyalakan();
$motor2->berbelok("kiri");
$motor2->isiBagasi("helm");
$motor2->ngelakson();
