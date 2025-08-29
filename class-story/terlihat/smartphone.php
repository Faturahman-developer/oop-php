<?php
class smartphone {
    public string $merek;
    public string $model;
    public int $ram;

    public function menyala(): void {
        echo "smartphone " . $this->merek . " " . $this->model . " menyala.<br>";
    }

    public function mati(): void {
        echo "smartphone " . $this->merek . " dimatikan.<br>";
    }

    public function telepon(string $nomor): void {
        echo "smartphone " . $this->merek . " sedang menelepon ke " . $nomor . ".<br>";
    }
}

$hp = new smartphone();
$hp->merek = "samsung";
$hp->model = "galaxy S23";
$hp->ram = 8;

$hp->menyala();
$hp->telepon("08123456789");
$hp->mati();

echo "<br>";
