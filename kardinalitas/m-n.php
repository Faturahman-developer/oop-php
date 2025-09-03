<?php
//banyak siswa ikut banyak eskul
class Siswa {
    private string $nama;
    private array $ekskul = [];

    public function __construct(string $nama) {
        $this->nama = $nama;
    }

    public function tambahEkskul(string $ekskul): void {
        $this->ekskul[] = $ekskul;
    }

    public function info(): void {
        echo "Siswa {$this->nama} ikut ekskul: " . implode(", ", $this->ekskul) . "<br>";
    }
}

$ani = new Siswa("fatur");
$ani->tambahEkskul("Basket");
$ani->tambahEkskul("Pramuka");

$budi = new Siswa("rudi");
$budi->tambahEkskul("Pramuka");
$budi->tambahEkskul("Paskibra");

$ani->info();
$budi->info();
