<?php
class motor {
    public string $merek;
    public string $warna;
    public int $cc;

    public function nyalakan() : void 
    {
        echo "motor " . $this->merek . " berwarna " . $this->warna . " dengan mesin " . $this->cc . "cc dinyalakan <br>";
    }

    public function ngelakson() : void 
    {
        echo "motor " . $this->merek . " membunyikan klakson : telolettt!! <br>";
    }

    public function berbelok(string $arah) : void
    {
        echo "motor" . $this->merek . " berbelok ke arah " . $arah . "<br>";
    }
}

$motor1 = new motor();
$motor1->merek = "yamaha";
$motor1->warna = "hitam";
$motor1->cc = 150;

$motor1->nyalakan();
$motor1->ngelakson();
$motor1->berbelok("kanan");
