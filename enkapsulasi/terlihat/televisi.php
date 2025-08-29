<?php
class televisi {
    private string $merek;
    private int $ukuranlayar;
    private string $jenislayar;

    //setter merek
    public function setmerek(string $merek) : void {
        $this->merek = $merek;
    }
    //getter merek
    public function getmerek() : string {
        return $this->merek;
    }

    //setter ukuran layar
    public function setukuranlayar(int $ukuranlayar) : void {
        $this->ukuranlayar = $ukuranlayar;
    }
    //getter ukuran layar
    public function getukuranlayar() : int {
        return $this->ukuranlayar;
    }

    //setter jenis layar
    public function setjenislayar(string $jenislayar) : void {
        $this->jenislayar = $jenislayar;
    }
    //getter jenis layar
    public function getjenislayar(string $jenislayar) : string {
        $this->jenislayar;
    }

    public function menyala() : void {
        echo "televisi " . $this->getmerek() . " ukuran " . $this->getukuranlayar() . " inc dengan layar " . $this->getjenislayar() . " dinyalakan <br>";
    }

    public function mati() : void {
        echo "televisi " . $this->getmerek() . " dimatikan <br>";
    }

    public function menggantichannel($channel) : void {
        echo "televisi " . $this->getmerek() . " berpidah channel ke " . $channel . "<br>";
    }
}

$televisi1 = new televisi();
$televisi1->setmerek("samsung");
$televisi1->setukuranlayar(43);
$televisi1->setjenislayar("led");

$televisi1->menyala();
$televisi1->menggantichannel("RCTI");
$televisi1->menggantichannel("Global");
$televisi1->mati();
