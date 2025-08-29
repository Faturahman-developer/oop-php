<?php
class aplikasi {
    public string $nama;
    public string $versi;

    public function berjalan(): void {
        echo "aplikasi " . $this->nama . " versi " . $this->versi . " sedang berjalan.<br>";
    }

    public function berhenti(): void {
        echo "aplikasi " . $this->nama . " versi " . $this->versi . " telah berhenti.<br>";
    }
}

$app1 = new aplikasi();
$app1->nama = "moota";
$app1->versi = "1.0";

$app1->berjalan();
$app1->berhenti();
?>
