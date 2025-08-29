<?php
class aplikasi {
    private string $nama;
    private string $versi;

    //setter nama
    public function setnama(string $nama) : void {
        $this->nama = $nama;
    }
    //getter nama
    public function getnama() : string {
        return $this->nama;
    }

    //setter versi
    public function setversi(string $versi) : void {
        $this->versi = $versi;
    }
    //getter versi
    public function getversi() : string {
        return $this->versi;
    }

    public function berjalan(): void {
        echo "aplikasi " . $this->getnama() . " versi " . $this->getversi() . " sedang berjalan.<br>";
    }

    public function berhenti(): void {
        echo "aplikasi " . $this->getnama() . " versi " . $this->getversi() . " telah berhenti.<br>";
    }
}

$app1 = new aplikasi();
$app1->setnama("moota");
$app1->setversi("1.0");

$app1->berjalan();
$app1->berhenti();
?>
