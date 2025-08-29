<?php
class mesincuci {
    private string $merek;
    private int $kapasitas;
    private string $tipe;

    //setter merek
    public function setmerek(string $merek) : void {
        $this->merek = $merek;
    }
    //getter merek
    public function getmerek() : string {
        return $this->merek;
    }

    //setter kapasitas
    public function setkapasitas(int $kapasitas) : void {
        if($kapasitas <= 0) {
            "kapasitas harus lebih dari 0";
        }else {
            $this->kapasitas = $kapasitas;
        }
    }
    //getter kapasitas
    public function getkapasitas() : int {
        return $this->kapasitas;
    }

    //setter tipe
    public function settipe(string $tipe) : void {
        $this->tipe = $tipe;
    }
    //getter tipe
    public function gettipe() : string {
        $this->tipe;
    }

    public function menyala(): void {
        echo "mesin cuci " . $this->getmerek() . " dinyalakan.<br>";
    }

    public function mulaicuci(): void {
        echo "mesin cuci " . $this->getmerek() . " dengan kapasitas " . $this->getkapasitas() . "kg sedang mencuci pakaian.<br>";
    }

    public function mati(): void {
        echo "mesin cuci " . $this->getmerek() . " dimatikan.<br>";
    }
}

//object
$mesin = new mesincuci();

//setter
$mesin->setmerek("LG");
$mesin->setkapasitas(7);
$mesin->settipe("front load");

//metode
$mesin->menyala();
$mesin->mulaicuci();
$mesin->mati();