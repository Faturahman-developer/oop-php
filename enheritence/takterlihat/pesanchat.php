<?php
class PesanChat {
    protected string $isi;
    protected string $pengirim;
    
    // setter & getter isi
    public function setIsi(string $isi) : void {
        $this->isi = $isi;
    }
    public function getIsi() : string {
        return $this->isi;
    }

    // setter & getter pengirim
    public function setPengirim(string $pengirim) : void {
        $this->pengirim = $pengirim;
    }
    public function getPengirim() : string {
        return $this->pengirim;
    }

    // metode
    public function kirim(): void {
        echo "Pesan dari {$this->pengirim} terkirim: '{$this->isi}'.<br>";
    }

    public function baca(): void {
        echo "Pesan dibaca: '{$this->isi}' dari {$this->pengirim}.<br>";
    }
}

class PesanGrup extends PesanChat {
    private string $namaGrup;

    // setter & getter namaGrup
    public function setNamaGrup(string $namaGrup) : void {
        $this->namaGrup = $namaGrup;
    }
    public function getNamaGrup() : string {
        return $this->namaGrup;
    }

    // metode tambahan
    public function kirimKeGrup(): void {
        echo "Pesan dari {$this->pengirim} terkirim ke grup '{$this->namaGrup}': '{$this->isi}'.<br>";
    }

    public function detailPesan(): void {
        echo "Detail Pesan Grup: '{$this->isi}' dari {$this->pengirim} di grup '{$this->namaGrup}'.<br>";
    }
}

$chat1 = new PesanGrup();
$chat1->setIsi("kumaha sehat?");
$chat1->setPengirim("Faturahman");
$chat1->setNamaGrup("Ngoding PHP");

$chat1->kirim();
$chat1->baca();
$chat1->kirimKeGrup();
$chat1->detailPesan();
?>
