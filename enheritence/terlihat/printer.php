<?php
class Printer {
    protected string $merek;
    protected string $tipe;
    protected string $warnaTinta;

    // setter & getter merek
    public function setMerek(string $merek) : void {
        $this->merek = $merek;
    }
    public function getMerek() : string {
        return $this->merek;
    }

    // setter & getter tipe
    public function setTipe(string $tipe) : void {
        $this->tipe = $tipe;
    }
    public function getTipe() : string {
        return $this->tipe;
    }

    // setter & getter warna tinta
    public function setWarnaTinta(string $warnaTinta) : void {
        $this->warnaTinta = $warnaTinta;
    }
    public function getWarnaTinta() : string {
        return $this->warnaTinta;
    }

    // metode umum
    public function menyala() : void {
        echo "Printer {$this->merek} tipe {$this->tipe} dinyalakan<br>";
    }

    public function mati() : void {
        echo "Printer {$this->merek} dimatikan<br>";
    }

    public function cetak(string $dokumen) : void {
        echo "Printer {$this->merek} sedang mencetak dokumen: {$dokumen} dengan tinta warna {$this->warnaTinta}<br>";
    }
}

//printer laser
class PrinterLaser extends Printer {
    private int $kecepatanCetak;

    // setter & getter kecepatanCetak
    public function setKecepatanCetak(int $kecepatan) : void {
        $this->kecepatanCetak = $kecepatan;
    }
    public function getKecepatanCetak() : int {
        return $this->kecepatanCetak;
    }

    // metode khusus
    public function cetakCepat(string $dokumen) : void {
        echo "Printer {$this->merek} tipe {$this->tipe} mencetak cepat dokumen {$dokumen} dengan kecepatan {$this->kecepatanCetak} halaman/menit<br>";
    }
}

$printer1 = new PrinterLaser();
$printer1->setMerek("Canon");
$printer1->setTipe("LaserJet");
$printer1->setWarnaTinta("Hitam");
$printer1->setKecepatanCetak(30);

$printer1->menyala();
$printer1->cetak("Laporan Keuangan");
$printer1->cetakCepat("Proposal Proyek");
$printer1->mati();