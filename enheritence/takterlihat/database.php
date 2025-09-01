<?php
class Database {
    protected string $nama;
    protected float $ukuran;

    // setter & getter nama
    public function setNama(string $nama) : void {
        $this->nama = $nama;
    }
    public function getNama() : string {
        return $this->nama;
    }

    // setter & getter ukuran
    public function setUkuran(float $ukuran) : void {
        $this->ukuran = $ukuran;
    }
    public function getUkuran() : float {
        return $this->ukuran;
    }

    // metode
    public function simpanData() : void {
        echo "Data baru berhasil disimpan ke database {$this->nama}.<br>";
    }

    public function updateData() : void {
        echo "Data di database {$this->nama} berhasil diperbarui.<br>";
    }

    public function hapusData() : void {
        echo "Data di database {$this->nama} berhasil dihapus.<br>";
    }
}

class DatabaseRelasional extends Database {
    private string $jenis;

    // setter & getter jenis
    public function setJenis(string $jenis) : void {
        $this->jenis = $jenis;
    }
    public function getJenis() : string {
        return $this->jenis;
    }

    // metode khusus
    public function koneksi() : void {
        echo "Koneksi berhasil ke {$this->jenis} database bernama {$this->nama} dengan ukuran {$this->ukuran} MB.<br>";
    }
}

$db1 = new DatabaseRelasional();
$db1->setNama("MootaDB");
$db1->setUkuran(150.3);
$db1->setJenis("MySQL");

$db1->simpanData();
$db1->updateData();
$db1->hapusData();
$db1->koneksi();
?>
