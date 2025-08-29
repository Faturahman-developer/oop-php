<?php
class game {
    private string $nama;
    private int $jumlahpemain;
    private int $level;

    //setter nama
    public function setnama (string $nama) : void {
        $this->nama = $nama;
    }
    //getter nama
    public function getnama () : string {
        return $this->nama;
    }

    //setter jumlah pemain
    public function setjumlahpemain(int $jumlahPemain) : void {
        if ($jumlahPemain <= 0 ) {
            echo "jumlah pemain tidak boleh nol atau negatif";
        }else {
            $this->jumlahpemain = $jumlahPemain;
        }
    }
    //getter jumlah pemain
    public function getjumlahpemain() : int {
        return $this->jumlahpemain;
    }

    //setter level
    public function setlevel(int $level) : void {
        if ($level < 1 ) { 
            echo "level tidak valid";
        }else {
            $this->level = $level;
        }
    }
    //getter level
    public function getlevel() : int {
        return $this->level;
    }

    public function dimainkan(): void {
        echo "game " . $this->getnama() . " sedang dimainkan oleh " . $this->getjumlahpemain() . " pemain di level " . $this->getlevel() . ".<br>";
    }

    public function dipause(): void {
        echo "game " . $this->getnama() . " dipause di level " . $this->getlevel() . ".<br>";
    }

    public function disave(): void {
        echo "game " . $this->getnama() . " telah disimpan di level " . $this->getlevel() . ".<br>";
    }
}

$game1 = new game();
$game1->setnama("mobile legend");
$game1->setjumlahpemain(10);
$game1->setlevel(15);

$game1->dimainkan();
$game1->dipause();
$game1->disave();
?>
