<?php
//1 guru mengajar banyak murid
class Guru {
    public string $nama;
    public array $murid = [];

    public function __construct(string $nama) {
        $this->nama = $nama;
    }

    public function tambahMurid(murid $murid) {
        $this->murid[] =$murid;
    }
    public function tampilkanMurid() {
        echo "Guru {$this->nama} punya murid : <br>";
        foreach ($this->murid as $m) {
            echo "- " . $m->nama . "<br>";
        }
    }
}

class Murid {
    public string $nama;

    public function __construct(string $nama) {
        $this->nama = $nama;
    }
}

$guru1 = new Guru("Pak Rezza");

$murid1 = new Murid("Faturahman");
$murid2 = new Murid("Arfi");
$murid3 = new Murid("Rudi");

$guru1->tambahMurid($murid1);
$guru1->tambahMurid($murid2);
$guru1->tambahMurid($murid3);

$guru1->tampilkanMurid();

