<?php
class eventkalender {
    public string $judul;
    public string $tanggal;
    public string $lokasi;

    //setter
    public function setjudul(string $judul) : void {
        $this->judul = $judul;
    }
    //getter judul
    public function getjudul() : string {
        return $this->judul;
    }

    //setter tanggal
    public function settanggal(string $tanggal) : void {
        $this->tanggal = $tanggal;
    }
    //getter tanggal
    public function gettanggal() : string {
        return $this->tanggal;
    }

    //setter lokasi
    public function setlokasi(string $lokasi) : void {
        $this->lokasi = $lokasi;
    }
    //getter
    public function getlokasi() : string {
        return $this->lokasi;
    }

    public function tambahEvent(): void {
        echo "event '" . $this->getjudul() . "' berhasil ditambahkan pada " . $this->gettanggal() . " di " . $this->getlokasi() . ".<br>";
    }

    public function hapusEvent(): void {
        echo "event '" . $this->getjudul() . "' pada " . $this->gettanggal() . " di " . $this->getlokasi() . " telah dihapus.<br>";
    }
}

$event1 = new eventkalender();
$event1->setjudul("ngopi");
$event1->settanggal("24-09-2025");
$event1->setlokasi("ruangan meeting");

$event1->tambahEvent();
$event1->hapusEvent();
?>
