<?php
class motor {
    private string $merek;
    private string $warna;
    private int $cc;

    //setter merek
    public function setmerek(string $merek) : void {
        $this->merek = $merek;
    }
    //getter warna
    public function getmerek() : string {
        return $this->merek;
    }

    //setter warna
    public function setwarna(string $warna) : void {
        $this->warna = $warna;
    }
    //getter warna
    public function getwarna() : string {
        return $this->warna;
    }

    //setter cc
    public function setcc(string $cc) : void {
        if ($cc <= 0) {
            "cc harus lebih dari 0";
        }else {
            $this->cc = $cc;
        }
    }
    //getter cc
    public function getcc() : int {
        $this->cc;
    }

    

    public function nyalakan() : void 
    {
        echo "motor " . $this->getmerek() . " berwarna " . $this->getwarna() . " dengan mesin " . $this->getcc() . "cc dinyalakan <br>";
    }

    public function ngelakson() : void 
    {
        echo "motor " . $this->getmerek() . " membunyikan klakson : telolettt!! <br>";
    }

    public function berbelok(string $arah) : void
    {
        echo "motor" . $this->getmerek() . " berbelok ke arah " . $arah . "<br>";
    }
}

//object
$motor1 = new motor();
//setter object
$motor1->setmerek("yamaha");
$motor1->setwarna("hitam");
$motor1->setcc(150);

$motor1->nyalakan();
$motor1->ngelakson();
$motor1->berbelok("kanan");
