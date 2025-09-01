<?php
class Notifikasi {
    protected string $pesan;
    protected string $waktu;

    // setter & getter pesan
    public function setPesan(string $pesan) : void {
        $this->pesan = $pesan;
    }
    public function getPesan() : string {
        return $this->pesan;
    }

    // setter & getter waktu
    public function setWaktu(string $waktu) : void {
        $this->waktu = $waktu;
    }
    public function getWaktu() : string {
        return $this->waktu;
    }

    // metode umum
    public function tampilkan() : void {
        echo "Notifikasi: '{$this->pesan}' pada {$this->waktu}.<br>";
    }

    public function hapus() : void {
        echo "Notifikasi '{$this->pesan}' telah dihapus.<br>";
    }

    public function tandai() : void {
        echo "Notifikasi '{$this->pesan}' telah ditandai.<br>";
    }
}

class NotifikasiEmail extends Notifikasi {
    private string $pengirim;

    // setter & getter pengirim
    public function setPengirim(string $pengirim) : void {
        $this->pengirim = $pengirim;
    }
    public function getPengirim() : string {
        return $this->pengirim;
    }

    // metode khusus
    public function tampilkanLengkap() : void {
        echo "Email dari {$this->pengirim}: '{$this->pesan}' pada {$this->waktu}.<br>";
    }
}

$notif1 = new NotifikasiEmail();
$notif1->setPesan("Pesan baru masuk");
$notif1->setWaktu("19:00");
$notif1->setPengirim("faturahmanfirzi@gmail.com");

$notif1->tampilkan();
$notif1->tandai();
$notif1->hapus();
$notif1->tampilkanLengkap();
?>
