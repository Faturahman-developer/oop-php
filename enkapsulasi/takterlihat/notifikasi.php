<?php
class notifikasi {
    public string $pesan;
    public string $waktu;

    //setter pesan
    public function setpesan(string $pesan) :  void {
        $this->pesan = $pesan;
    }
    //getter pesan
    public function getpesan() : string {
       return $this->pesan;
    }

    //setter waktu
    public function setwaktu(string $waktu) : void {
        $this->waktu = $waktu;
    }
    //getter waktu
    public function getwaktu() : string {
         return $this->waktu;
    }

    public function tampilkan(): void {
        echo "notifikasi: '" . $this->getpesan() . "' pada " . $this->getwaktu() . ".<br>";
    }

    public function hapus(): void {
        echo "notifikasi '" . $this->getpesan() . "' telah dihapus.<br>";
    }

    public function tandai(): void {
        echo "notifikasi '" . $this->getpesan() . "' telah ditandai.<br>";
    }
}

$notif1 = new notifikasi();
$notif1->setpesan("pesan baru masuk");
$notif1->setwaktu("19:00");

$notif1->tampilkan();
$notif1->tandai();
$notif1->hapus();
?>
