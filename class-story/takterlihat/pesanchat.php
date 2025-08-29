<?php
class pesanchat {
    public string $isi;
    public string $pengirim;

    public function kirim(): void {
        echo "pesan dari " . $this->pengirim . " terkirim: '" . $this->isi . "'.<br>";
    }

    public function baca(): void {
        echo "pesan dibaca: '" . $this->isi . "' dari " . $this->pengirim . ".<br>";
    }
}


$chat1 = new pesanchat();
$chat1->isi = "kumaha sehat?";
$chat1->pengirim = "faturahman";


$chat1->kirim();
$chat1->baca();
?>
