<?php
class pesanchat {
    public string $isi;
    public string $pengirim;
    
    //setter isi
    public function setisi(string $isi) : void {
        $this->isi = $isi;
    }
    //getter isi
    public function getisi() : string {
        return $this->isi;
    }

    //setter pengirim
    public function setpengirim(string $pengirim) : void {
        $this->pengirim = $pengirim;
    }
    //getter pengirim
    public function getpengirim() : string {
        return $this->pengirim;
    }

    public function kirim(): void {
        echo "pesan dari " . $this->getpengirim() . " terkirim: '" . $this->getisi() . "'.<br>";
    }

    public function baca(): void {
        echo "pesan dibaca: '" . $this->getisi() . "' dari " . $this->getpengirim() . ".<br>";
    }
}


$chat1 = new pesanchat();
$chat1->setisi("kumaha sehat?");
$chat1->setpengirim("faturahman");


$chat1->kirim();
$chat1->baca();
?>
