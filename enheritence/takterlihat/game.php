<?php
class Game {
    protected string $nama;
    protected int $jumlahPemain;
    protected int $level;

    // setter & getter nama
    public function setNama(string $nama) : void {
        $this->nama = $nama;
    }
    public function getNama() : string {
        return $this->nama;
    }

    // setter & getter jumlah pemain
    public function setJumlahPemain(int $jumlahPemain) : void {
        if ($jumlahPemain <= 0) {
            echo "Jumlah pemain tidak boleh nol atau negatif.<br>";
        } else {
            $this->jumlahPemain = $jumlahPemain;
        }
    }
    public function getJumlahPemain() : int {
        return $this->jumlahPemain;
    }

    // setter & getter level
    public function setLevel(int $level) : void {
        if ($level < 1) {
            echo "Level tidak valid.<br>";
        } else {
            $this->level = $level;
        }
    }
    public function getLevel() : int {
        return $this->level;
    }

    // metode 
    public function dimainkan() : void {
        echo "Game {$this->nama} sedang dimainkan oleh {$this->jumlahPemain} pemain di level {$this->level}.<br>";
    }

    public function dipause() : void {
        echo "Game {$this->nama} dipause di level {$this->level}.<br>";
    }

    public function disave() : void {
        echo "Game {$this->nama} telah disimpan di level {$this->level}.<br>";
    }
}

class GameOnline extends Game {
    private string $mode;

    // setter & getter mode
    public function setMode(string $mode) : void {
        $this->mode = $mode;
    }
    public function getMode() : string {
        return $this->mode;
    }

    // metode
    public function infoLengkap() : void {
        echo "Game online {$this->nama} dimainkan oleh {$this->jumlahPemain} pemain di level {$this->level} dengan mode {$this->mode}.<br>";
    }
}

$game1 = new GameOnline();
$game1->setNama("Mobile Legend");
$game1->setJumlahPemain(10);
$game1->setLevel(15);
$game1->setMode("Ranked");

$game1->dimainkan();
$game1->dipause();
$game1->disave();
$game1->infoLengkap();
?>
