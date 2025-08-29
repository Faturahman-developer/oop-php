<?php
class ac {
    private string $merek;
    private int $pk;
    private string $warna;
    
    //setter merek
    public function setmerek(string $merek) : void {
        $this->merek = $merek;
    }
    //getter merek
    public function getmerek() : string {
        return $this->merek;
    }
    //setter pk
    public function setpk(int $pk) : void {
        if ($pk <= 0) {
            echo "pk harus lebih dari 0";
        }else {
             $this->pk = $pk;
        }
    }
    //getter pk
    public function getpk() : int {
        return $this->pk;
    }
    //setter warna
    public function setwarna(string $warna) : void {
        $this->warna = $warna;
    }
    //getter warna
    public function getwarna() {
        return $this->warna;
    }


    public function menyala() : void {
        echo "ac " . $this->getmerek() . " " . $this->getpk() . " pk berwarna " . $this->getwarna() . " dinyalakan <br>";
    }
    
    public function mati () : void {
        echo "ac " . $this->getmerek() . " dimatikan <br>";
    }

    public function atursuhu(int $suhu) : void {
        echo "suhu ac " . $this->getmerek() . " diatur ke " . $suhu . " celcius <br?";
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


