<?php
class Smartphone {
    protected string $merek;
    protected string $model;
    protected int $ram;

    // setter & getter merek
    public function setMerek(string $merek) : void {
        $this->merek = $merek;
    }
    public function getMerek() : string {
        return $this->merek;
    }

    // setter & getter model
    public function setModel(string $model) : void {
        $this->model = $model;
    }
    public function getModel() : string {
        return $this->model;
    }

    // setter & getter RAM
    public function setRam(int $ram) : void {
        if ($ram <= 0) {
            echo "RAM tidak boleh nol atau negatif<br>";
        } else {
            $this->ram = $ram;
        }
    }
    public function getRam() : int {
        return $this->ram;
    }

    // metode
    public function menyala() : void {
        echo "Smartphone {$this->merek} {$this->model} dengan RAM {$this->ram}GB menyala<br>";
    }

    public function mati() : void {
        echo "Smartphone {$this->merek} {$this->model} dimatikan<br>";
    }

    public function telepon(string $nomor) : void {
        echo "Smartphone {$this->merek} {$this->model} sedang menelepon ke {$nomor}<br>";
    }
}

class SmartphoneGaming extends Smartphone {
    private string $gpu;

    // setter & getter GPU
    public function setGpu(string $gpu) : void {
        $this->gpu = $gpu;
    }
    public function getGpu() : string {
        return $this->gpu;
    }

    // metode
    public function mainGame(string $game) : void {
        echo "Smartphone gaming {$this->merek} {$this->model} dengan GPU {$this->gpu} sedang memainkan game {$game}<br>";
    }
}

// smartphone gaming
$hp = new SmartphoneGaming();
$hp->setMerek("Asus");
$hp->setModel("ROG Phone 7");
$hp->setRam(16);
$hp->setGpu("Adreno 740");

$hp->menyala();
$hp->mainGame("PUBG Mobile");
$hp->telepon("0881023054490");
$hp->mati();
