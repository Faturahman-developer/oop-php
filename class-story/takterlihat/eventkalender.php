<?php
class eventkalender {
    public string $judul;
    public string $tanggal;
    public string $lokasi;

    public function tambahEvent(): void {
        echo "event '" . $this->judul . "' berhasil ditambahkan pada " . $this->tanggal . " di " . $this->lokasi . ".<br>";
    }

    public function hapusEvent(): void {
        echo "event '" . $this->judul . "' pada " . $this->tanggal . " di " . $this->lokasi . " telah dihapus.<br>";
    }
}

$event1 = new eventkalender();
$event1->judul = "rapat tim";
$event1->tanggal = "2025-09-01";
$event1->lokasi = "ruang meeting lt.2";

$event1->tambahEvent();
$event1->hapusEvent();
?>
