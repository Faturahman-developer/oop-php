<?php
// 1 sekolah -> banyak siswa -> tiap siswa bisa ikut banyak eskul
class Sekolah {
    private string $nama;
    private array $siswa = [];

    public function __construct(string $nama) {
        $this->nama = $nama;
    }

    public function tambahSiswa(Siswa $siswa): void {
        $this->siswa[] = $siswa;
    }

    public function info(): void {
        echo "Sekolah {$this->nama} punya siswa:<br>";
        foreach ($this->siswa as $s) {
            $s->info();
        }
    }
}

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
        echo "- {$this->nama} ikut ekskul: " . implode(", ", $this->ekskul) . "<br>";
    }
}

$sekolah = new Sekolah("SMAN 2");
$ani = new Siswa("Fatur");
$ani->tambahEkskul("Basket");
$ani->tambahEkskul("Pramuka");

$budi = new Siswa("Fatur");
$budi->tambahEkskul("Paskibra");

$sekolah->tambahSiswa($ani);
$sekolah->tambahSiswa($budi);

$sekolah->info();
