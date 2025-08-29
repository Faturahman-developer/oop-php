
<?php
class laptop {
    public string $merek;
    public string $ram;
    public string $warna;

    
    //setter merek
    public function setmerek(string $merek) : void {
        $this->merek = $merek;
    }
    //getter merek
    public function getmerek() : string {
        return $this->merek;
    }

    //setter ram
    public function setram(string $ram) : void {
        $this->ram = $ram;
    }
    //getter ram
    public function getram() : string {
        return $this->ram;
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
         echo "menyala : " . "laptop " . $this->getmerek() . " berwarna " . $this->getwarna() . " dengan RAM " . $this->getram() . " sedang menyala.<br>";
    } 

    public function memproses(string $proses) : void {
        echo "memproses : " . "laptop" . $this->getmerek() . " sedang memproses " . $proses . "<br>";
    }

    public function mematikan() : void {
        echo "mematikan : " . "laptop" . $this->getmerek() . " dimatikan";
    }
}

//object
$laptop1 = new laptop();
//set object
$laptop1->setmerek("dell precission 5510");
$laptop1->setram("32GB");
$laptop1->setwarna("silver");

//metode
$laptop1->menyala();
$laptop1->memproses("mejalankan aplikasi visual studio code");
$laptop1->mematikan();