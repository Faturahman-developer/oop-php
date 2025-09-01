<?php
class pendinginRuangan {
    protected string $merek;
    protected int $ukuran;
    protected string $warna;

    //setter & getter merek
    public function setmerek(string $merek) : void {
        $this->merek = $merek;
    }
    public function getmerek() : string {
        return $this->merek;
    }
    //setter & getter ukuran
    public function setukuran(int $ukuran) : void {
        if ($ukuran <= 0) {
            echo "ukuran kipas harus lebih dari 0 inc";
        }else {
            $this->ukuran = $ukuran;
        }
    }
    public function getukuran() : int {
        return $this->ukuran;
    }
    //setter & getter warna
    public function setwarna(string $warna) : void {
        $this->warna = $warna;
    }
    public function getwarna() : string {
        return $this->warna;
    }
    //metode
    public function menyala() : void {
        echo "kipas angin " . $this->getmerek() . " berukuran " . $this->getukuran() . " inc berwarna " . $this->getwarna()  . "<br>";
    }
    
    public function mati() : void    {
        echo "kipas angin " . $this->getmerek() . " dimatikan <br>";
    }

}

class kipasAngin extends pendinginRuangan {
    private int $jumlahBalingBaling;  

    //setter & getter 
    public function setjumlahBalingBaling(int $jumlahBalingBaling): void {
     $this->jumlahbalingbaling = $jumlahBalingBaling;
    }
    public function getjumlahbalingbaling() : int {
        return $this->jumlahBalingBaling;
    }

    public function infoKipasAngin(): void {
       echo  "kipas angin {$this->merek} berukuran {$this->ukuran} ukuran {$this->ukuran} dengan jumlah baling-baling {$this->jumlahbalingbaling}";
    }
}

//object
$kipas1 = new kipasangin();
//setter object
$kipas1->setmerek("cosmos");
$kipas1->setukuran(16);
$kipas1->setwarna("putih");
$kipas1->setjumlahBalingBaling(4);

//metode
$kipas1->menyala();
$kipas1->mati();
$kipas1->infoKipasAngin();