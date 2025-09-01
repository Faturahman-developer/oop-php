<?php
class MesinCuci {
    protected string $merek;
    protected int $kapasitas;
    protected string $tipe;

    // setter & getter merek
    public function setMerek(string $merek) : void {
        $this->merek = $merek;
    }
    public function getMerek() : string {
        return $this->merek;
    }

    // setter & getter kapasitas
    public function setKapasitas(int $kapasitas) : void {
        if ($kapasitas <= 0) {
            echo "Kapasitas harus lebih dari 0!<br>";
        } else {
            $this->kapasitas = $kapasitas;
        }
    }
    public function getKapasitas() : int {
        return $this->kapasitas;
    }

    // setter & getter tipe
    public function setTipe(string $tipe) : void {
        $this->tipe = $tipe;
    }
    public function getTipe() : string {
        return $this->tipe;
    }

    // metode
    public function menyala(): void {
        echo "{$this->merek} ({$this->tipe}) sedang menyala<br>";
    }

    public function mulaiCuci(): void {
        echo "{$this->merek} dengan kapasitas {$this->kapasitas} kg sedang mencuci pakaian<br>";
    }

    public function mati(): void {
        echo "{$this->merek} dimatikan<br>";
    }
}

class MesinCuciOtomatis extends MesinCuci {
    private string $mode;

    // setter & getter mode
    public function setMode(string $mode): void {
        $this->mode = $mode;
    }
    public function getMode(): string {
        return $this->mode;
    }

    // metode
    public function aturMode(): void {
        echo "{$this->merek} ({$this->tipe}) diatur ke mode {$this->mode}<br>";
    }
}

class MesinCuciManual extends MesinCuci {
    private bool $pakaiTuas = false;

    // metode
    public function putarTuas(): void {
        $this->pakaiTuas = true;
        echo "{$this->merek} ({$this->tipe}) sedang diputar tuasnya<br>";
    }

    public function bilas(): void {
        if ($this->pakaiTuas) {
            echo "{$this->merek} ({$this->tipe}) sedang membilas pakaian<br>";
        } else {
            echo "{$this->merek} belum diputar tuas, tidak bisa membilas!<br>";
        }
    }
}

// mesin cuci otomatis
$otomatis = new MesinCuciOtomatis();
$otomatis->setMerek("LG");
$otomatis->setKapasitas(7);
$otomatis->setTipe("Front Load");
$otomatis->setMode("Cepat");

$otomatis->menyala();
$otomatis->mulaiCuci();
$otomatis->aturMode();
$otomatis->mati();

echo "<hr>";

// mesin cuci manual
$manual = new MesinCuciManual();
$manual->setMerek("Sharp");
$manual->setKapasitas(10);
$manual->setTipe("Top Load");

$manual->menyala();
$manual->mulaiCuci();
$manual->putarTuas();
$manual->bilas();
$manual->mati();
