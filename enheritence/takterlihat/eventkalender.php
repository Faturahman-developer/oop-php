<?php
class EventKalender {
    protected string $judul;
    protected string $tanggal;
    protected string $lokasi;

    // setter & getter judul
    public function setJudul(string $judul) : void {
        $this->judul = $judul;
    }
    public function getJudul() : string {
        return $this->judul;
    }

    // setter & getter tanggal
    public function setTanggal(string $tanggal) : void {
        $this->tanggal = $tanggal;
    }
    public function getTanggal() : string {
        return $this->tanggal;
    }

    // setter & getter lokasi
    public function setLokasi(string $lokasi) : void {
        $this->lokasi = $lokasi;
    }
    public function getLokasi() : string {
        return $this->lokasi;
    }

    // metode umum
    public function tambahEvent() : void {
        echo "Event '{$this->judul}' berhasil ditambahkan pada {$this->tanggal} di {$this->lokasi}.<br>";
    }

    public function hapusEvent() : void {
        echo "Event '{$this->judul}' pada {$this->tanggal} di {$this->lokasi} telah dihapus.<br>";
    }
}

class EventSpesial extends EventKalender {
    private string $penyelenggara;

    // setter & getter penyelenggara
    public function setPenyelenggara(string $penyelenggara) : void {
        $this->penyelenggara = $penyelenggara;
    }
    public function getPenyelenggara() : string {
        return $this->penyelenggara;
    }

    // metode
    public function infoLengkap() : void {
        echo "Event spesial '{$this->judul}' diselenggarakan oleh {$this->penyelenggara} pada {$this->tanggal} di {$this->lokasi}.<br>";
    }
}

// === Object ===
$event1 = new EventSpesial();
$event1->setJudul("Ngopi Bareng");
$event1->setTanggal("24-09-2025");
$event1->setLokasi("Studio Moota");
$event1->setPenyelenggara("Fattah Tecno");

$event1->tambahEvent();
$event1->hapusEvent();
$event1->infoLengkap();
?>
