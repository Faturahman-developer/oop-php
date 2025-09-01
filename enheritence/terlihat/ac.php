<?php
class pendinginRuangan{
    protected string $merek;
    protected string $warna;

    //setter & getter merek
    public function setmerek(string $merek) : void {
        $this->merek = $merek;
    }
    public function getmerek() : string {
        return $this->merek;
    }
    //setter & getter warna
    public function setwarna(string $warna) : void {
        $this->warna = $warna;
    }
    public function getwarna() {
        return $this->warna;
    }
    //metode
    public function menyala() : void {
        echo "AC " . $this->merek . " " . $this->getpk() . " pk berwarna " . $this->warna . " dinyalakan <br>";
    }
    public function mati () : void {
        echo "AC " . $this->merek . " dimatikan <br>";
    }
}

class ac extends pendinginRuangan {
    private int $pk;
    
    //setter & getter pk
    public function setpk(int $pk) : void {
        if ($pk <= 0) {
            echo "Pk harus lebih dari 0";
        }else {
             $this->pk = $pk;
        }
    }
    public function getpk() : int {
        return $this->pk;
    }
    //metode
    public function atursuhu(int $suhu) : void {
        echo "Suhu ac " . $this->merek . " diatur ke " . $suhu . " celcius <br?";
    }
}

//object
$ac1 = new ac();
//setter
$ac1->setmerek("daikin");
$ac1->setpk(1);
$ac1->setwarna("putih");

//metode
$ac1->menyala();
$ac1->mati();
$ac1->atursuhu(18);


