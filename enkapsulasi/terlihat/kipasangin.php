<?php
class kipasangin {
    private string $merek;
    private int $ukuran;
    private string $warna;

    //setter merek
    public function setmerek(string $merek) : void {
        $this->merek = $merek;
    }
    //getter merek
    public function getmerek() : string {
        return $this->merek;
    }

    //setter ukuran
    public function setukuran(int $ukuran) : void {
        if ($ukuran <= 0) {
            echo "ukuran kipas harus lebih dari 0 inc";
        }else {
            $this->ukuran = $ukuran;
        }
    }
    //getter ukuran
    public function getukuran() : int {
        return $this->ukuran;
    }

    //setter warna
    public function setwarna(string $warna) : void {
        $this->warna = $warna;
    }
    //getter warna
    public function getwarna() : string {
        return $this->warna;
    }

    public function menyala() : void {
        echo "kipas angin " . $this->getmerek() . " berukuran " . $this->getukuran() . " inc berwarna " . $this->getwarna()  . "<br>";
    }

    public function mati() : void    {
        echo "kipas angin " . $this->getmerek() . " dimatikan <br>";
    }
}

//object
$kipas1 = new kipasangin();
//setter object
$kipas1->setmerek("cosmos");
$kipas1->setukuran(16);
$kipas1->setwarna("putih");

//metode
$kipas1->menyala();
$kipas1->mati();