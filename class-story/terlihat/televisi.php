<?php
class televisi {
    public string $merek;
    public int $ukuranlayar;
    public string $jenislayar;

    public function menyala() : void {
        echo "televisi " . $this->merek . " ukuran " . $this->ukuranlayar . " inc dengan layar " . $this->jenislayar . " dinyalakan <br>";
    }

    public function mati() : void {
        echo "televisi " . $this->merek . " dimatikan <br>";
    }

    public function menggantichannel($channel) : void {
        echo "televisi " . $this->merek . " berpidah channel ke " . $channel . "<br>";
    }
}

$televisi1 = new televisi();
$televisi1->merek = "samsung";
$televisi1->ukuranlayar = 43;
$televisi1->jenislayar = "LED";

$televisi1->menyala();
$televisi1->menggantichannel("RCTI");
$televisi1->menggantichannel("Global");
$televisi1->mati();
