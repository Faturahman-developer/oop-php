<?php
class notifikasi {
    public string $pesan;
    public string $waktu;

    public function tampilkan(): void {
        echo "notifikasi: '" . $this->pesan . "' pada " . $this->waktu . ".<br>";
    }

    public function hapus(): void {
        echo "notifikasi '" . $this->pesan . "' telah dihapus.<br>";
    }

    public function tandai(): void {
        echo "notifikasi '" . $this->pesan . "' telah ditandai.<br>";
    }
}

$notif1 = new notifikasi();
$notif1->pesan = "ada pesan baru dari admin";
$notif1->waktu = "26-08-2025 09:30";

$notif1->tampilkan();
$notif1->tandai();
$notif1->hapus();
?>
