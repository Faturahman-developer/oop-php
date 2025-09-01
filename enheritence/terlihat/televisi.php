<?php
class Televisi {
    protected string $merek;
    protected int $ukuranLayar;
    protected string $jenisLayar;

    // setter & getter merek
    public function setMerek(string $merek) : void {
        $this->merek = $merek;
    }
    public function getMerek() : string {
        return $this->merek;
    }

    // setter & getter ukuran layar
    public function setUkuranLayar(int $ukuranLayar) : void {
        $this->ukuranLayar = $ukuranLayar;
    }
    public function getUkuranLayar() : int {
        return $this->ukuranLayar;
    }

    // setter & getter jenis layar
    public function setJenisLayar(string $jenisLayar) : void {
        $this->jenisLayar = $jenisLayar;
    }
    public function getJenisLayar() : string {
        return $this->jenisLayar;
    }

    // metode umum
    public function menyala() : void {
        echo "Televisi {$this->merek} ukuran {$this->ukuranLayar} inc dengan layar {$this->jenisLayar} dinyalakan<br>";
    }

    public function mati() : void {
        echo "Televisi {$this->merek} dimatikan<br>";
    }

    public function menggantiChannel(string $channel) : void {
        echo "Televisi {$this->merek} berpindah channel ke {$channel}<br>";
    }
}

// televisi smart
class TelevisiSmart extends Televisi {
    private string $sistemOperasi;

    // setter & getter sistem operasi
    public function setSistemOperasi(string $sistemOperasi) : void {
        $this->sistemOperasi = $sistemOperasi;
    }
    public function getSistemOperasi() : string {
        return $this->sistemOperasi;
    }

    // metode khusus
    public function streaming(string $aplikasi) : void {
        echo "Televisi Smart {$this->merek} menjalankan aplikasi streaming {$aplikasi} di OS {$this->sistemOperasi}<br>";
    }
}

$tv = new TelevisiSmart();
$tv->setMerek("Samsung");
$tv->setUkuranLayar(55);
$tv->setJenisLayar("OLED");
$tv->setSistemOperasi("TizenOS");

$tv->menyala();
$tv->menggantiChannel("RCTI");
$tv->streaming("Netflix");
$tv->mati();
