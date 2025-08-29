<?php
class database {
    public string $nama;
    public float $ukuran;
    
    //setter nama
    public function setnama(string $nama) : void {
        $this->nama = $nama;
    }
    //getter nama
    public function getnama() : string {
        return $this->nama;
    }

    //setter ukuran
    public function setukuran(float $ukuran) : void {
        $this->ukuran = $ukuran;
    }
    //getter ukuran
    public function getukuran() : string {
        return $this->ukuran;
    }

    public function simpanData(): void {
        echo "data baru berhasil disimpan ke database " . $this->getnama() . ".<br>";
    }

    public function updateData(): void {
        echo "data di database " . $this->getnama() . " berhasil diperbarui.<br>";
    }

    public function hapusData(): void {
        echo "data di database " . $this->getnama() . " berhasil dihapus.<br>";
    }
}

$db1 = new database();
$db1->setnama("moota");
$db1->setukuran(150.3);

$db1->simpanData();
$db1->updateData();
$db1->hapusData();
?>
