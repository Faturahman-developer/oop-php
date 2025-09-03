<?php
//banyak murid punya 1 guru wali
class Guru {
    private string $nama;

    public function __construct(string $nama) {
        $this->nama = $nama;
    }
    public function getNama(): string {
        return $this->nama;
    }
}

class Murid {
    private string $nama;
    private Guru $guru;

    public function __construct(string $nama, Guru $guru) {
        $this->nama = $nama;
        $this->guru = $guru;
    }
    
    public function info() : void {
        echo "Murid {$this->nama} dibimbing oleh {$this->guru->getNama()} <br>";
    }
}

$guru = new Guru("Pak Rezza");
$murid1 = new Murid("fatur", $guru);
$murid2 = new Murid("rudi", $guru);

$murid1->info();
$murid2->info();