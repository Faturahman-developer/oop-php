<?php
//1 perusahaan -> banyak karyawan -> tiap karyawan punya 1 jabatan
class Perusahaan {
    private string $nama;
    private array $karyawan = [];

    public function __construct(string $nama) {
        $this->nama = $nama;
    }

    public function tambahKaryawan(Karyawan $karyawan): void {
        $this->karyawan[] = $karyawan;
    }

    public function info(): void {
        echo "Perusahaan {$this->nama} punya karyawan:<br>";
        foreach ($this->karyawan as $k) {
            $k->info();
        }
    }
}

class Karyawan {
    private string $nama;
    private string $jabatan;

    public function __construct(string $nama, string $jabatan) {
        $this->nama = $nama;
        $this->jabatan = $jabatan;
    }

    public function info(): void {
        echo "- {$this->nama} sebagai {$this->jabatan}<br>";
    }
}

$perusahaan = new Perusahaan("Moota");
$perusahaan->tambahKaryawan(new Karyawan("rudi", "Programmer"));
$perusahaan->tambahKaryawan(new Karyawan("fatur", "Designer"));

$perusahaan->info();
