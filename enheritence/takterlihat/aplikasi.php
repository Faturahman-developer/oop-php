<?php
class Aplikasi {
    protected string $nama;
    protected string $versi;

    // setter & getter nama
    public function setNama(string $nama) : void {
        $this->nama = $nama;
    }
    public function getNama() : string {
        return $this->nama;
    }

    // setter & getter versi
    public function setVersi(string $versi) : void {
        $this->versi = $versi;
    }
    public function getVersi() : string {
        return $this->versi;
    }

    // metode umum
    public function berjalan() : void {
        echo "Aplikasi {$this->nama} versi {$this->versi} sedang berjalan.<br>";
    }

    public function berhenti() : void {
        echo "Aplikasi {$this->nama} versi {$this->versi} telah berhenti.<br>";
    }
}

class Game extends Aplikasi {
    private string $developer;

    // setter & getter developer
    public function setDeveloper(string $developer) : void {
        $this->developer = $developer;
    }
    public function getDeveloper() : string {
        return $this->developer;
    }

    // metode khusus
    public function updateGame(string $versiBaru) : void {
        echo "Game {$this->nama} dari {$this->developer} diupdate dari versi {$this->versi} ke versi {$versiBaru}.<br>";
        $this->versi = $versiBaru;
    }
}

// === Object ===
$app1 = new Game();
$app1->setNama("Moota");
$app1->setVersi("1.0");
$app1->setDeveloper("Fattah Tekno");

$app1->berjalan();
$app1->updateGame("2.0");
$app1->berhenti();
?>
