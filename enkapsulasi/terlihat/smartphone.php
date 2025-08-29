<?php
class smartphone {
    private string $merek;
    private string $model;
    private int $ram;

    //setter merek
    public function setmerek(string $merek) : void {
        $this->merek = $merek;
    }
    //getter merek
    public function getmerek() : string {
        return $this->merek;
    }

    //setter model
    public function setmodel(string $model) : void {
        $this->model = $model;
    }
    //getter model
    public function getmodel() : string {
        return $this->model;
    }

    //setter ram
    public function setram(int $ram) : void {
        if ($ram <= 0) {
            echo "ram tidak boleh nol dan negatif";
        }else {
            $this->ram = $ram;
        }
    }
    //getter ram
    public function getram() : int {
        return $this->ram;
    }

    public function menyala(): void {
        echo "smartphone " . $this->getmerek() . " " . $this->getmodel() . " menyala.<br>";
    }

    public function mati(): void {
        echo "smartphone " . $this->getmerek() . " dimatikan.<br>";
    }

    public function telepon(string $nomor): void {
        echo "smartphone " . $this->getmerek() . " sedang menelepon ke " . $nomor . ".<br>";
    }
}

$hp = new smartphone();
$hp->setmerek("samsung");
$hp->setmodel("galaxy s");
$hp->setram(32);

$hp->menyala();
$hp->telepon("08123456789");
$hp->mati();

echo "<br>";
