<?php
class laptop {
    public string $merek;
    public string $ram;
    public string $warna;

    public function menyala() : void {
         echo "menyala : " . "laptop " . $this->merek . " berwarna " . $this->warna . " dengan RAM " . $this->ram . " sedang menyala.<br>";
    } 

    public function memproses(string $proses) : void {
        echo "memproses : " . "laptop" . $this->merek . " sedang memproses " . $proses . "<br>";
    }

    public function mematikan() : void {
        echo "mematikan : " . "laptop" . $this->merek . " dimatikan";
    }
}


$laptop1 = new laptop();
$laptop1->merek = "dell precission 5510";
$laptop1->ram = "32GB";
$laptop1->warna = "silver";

$laptop1->menyala();
$laptop1->memproses("mejalankan aplikasi visual studio code");
$laptop1->mematikan();