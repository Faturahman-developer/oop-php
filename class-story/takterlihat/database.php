<?php
class database {
    public string $nama;
    public float $ukuran;

    public function simpanData(): void {
        echo "data baru berhasil disimpan ke database " . $this->nama . ".<br>";
    }

    public function updateData(): void {
        echo "data di database " . $this->nama . " berhasil diperbarui.<br>";
    }

    public function hapusData(): void {
        echo "data di database " . $this->nama . " berhasil dihapus.<br>";
    }
}

$db1 = new database();
$db1->nama = "moota";
$db1->ukuran = 150.5; 

$db1->simpanData();
$db1->updateData();
$db1->hapusData();
?>
