<?php
class Laptop {
    protected string $merek;
    protected string $ram;
    protected string $warna;

    //setter & getter merek
    public function setMerek(string $merek) : void {
        $this->merek = $merek;
    }
    public function getMerek() : string {
        return $this->merek;
    }
    //setter & getter ram
    public function setRam(string $ram) : void {
        $this->ram = $ram;
    }
    public function getRam() : string {
        return $this->ram;
    }
    //setter & getter warna
    public function setWarna(string $warna) : void {
        $this->warna = $warna;
    }
    public function getWarna() : string {
        return $this->warna;
    }
    //method umum
    public function menyala() : void {
        echo "Menyala Laptop {$this->getMerek()} berwarna {$this->getWarna()} dengan RAM {$this->getRam()} sedang menyala.<br>";
    } 

    public function memproses(string $proses) : void {
        echo "Memproses Laptop {$this->getMerek()} sedang memproses {$proses}.<br>";
    }

    public function mematikan() : void {
        echo "Mematikan Laptop {$this->getMerek()} dimatikan.<br>";
    }
}

class LaptopGaming extends Laptop {
    private string $gpu;

    //setter & getter gpu
    public function setGpu(string $gpu): void {
        $this->gpu = $gpu;
    }
    public function getGpu(): string {
        return $this->gpu;
    }

    //method
    public function mainGame(string $game): void {
        echo "Laptop gaming {$this->getMerek()} dengan GPU {$this->getGpu()} sedang memainkan game {$game}.<br>";
    }
}

//laptop gaming
$laptop1 = new LaptopGaming();
$laptop1->setMerek("Asus ROG");
$laptop1->setRam("32GB");
$laptop1->setWarna("Hitam");
$laptop1->setGpu("RTX 4080");

$laptop1->menyala();
$laptop1->mainGame("PUBG");
$laptop1->memproses("video 4K");
$laptop1->mematikan();
