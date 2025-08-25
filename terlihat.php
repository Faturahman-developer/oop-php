<?php

//1.laptop
class laptop {
    public string $merk;
    public string $ukuranlayar;
    public string $ram;
    public string $penyimpanan;

    public function menyala() : string
    {
        return "laptop menyala";
    } 
}

//2.motor
class motor {
    public string $merek;
    public string $kapasitas;
    public int $jumlahroda;
    public string $warna;

    public function berhenti() : string 
    {
        return "motor berhenti";
    }

    public function ngelakson() : string 
    {
        return "kelakson bunyi";
    }

    public function berbelok() : string 
    {
        return "motor berbelok";
    }
}

//3.televisi
class televisi {
    public string $merek;
    public string $ukuranlayar;
    public string $jenislayar;

    public function menyala() : string 
    {
        return "telivisi menyala";
    }

    public function mati() : string 
    {
        return "telivisi mati";
    }

    public function menggantichannel() : string 
    {
        return "menganti channel televisi";
    }
}


//4.kipas angin
class kipasangin {
    public string $merek;
    public int $jumlahbalingbaling;
    public string $kecepatan;

    public function menyala() : string 
    {
        return "kipas angin menyala";
    }

    public function mati() : string 
    {
        return "kipas angin mati";
    }
}

//4.lampu
class lampu {
    public string $jenisLED;
    public string $daya;
    public string $warnacahaya;

    public function menyala() : string 
    {
        return "lampu menyala";
    }

    public function mati() : string 
    {
        return "lampu angin mati";
    }

    public function menghasilkancahaya() : string 
    {
        return "lampu menghasilkan cahaya";
    }
}

//6.printer
class printer {
    public function menyala() : string 
    {
        return "printer angin menyala";
    }

    public function mati() : string 
    {
        return "printer angin mati";
    }

    public function mencetakdokumen() : string 
    {
        return "mencetak dokumen";
    }
}

//7.ac
class ac {
    public string $kapasitas;
    public string $merek;
    public string $tipe;

    public function mendinginkanruangan() : string {
        return "ac mendinginkan ruangan";
    }
    
    public function mengatursuhu() : string {
        return "ac mengatur suhu";
    }
}

//8.smartphone
class smartphone {
    public string $merek;
    public string $ukuranlayar;
    public string $ram;

    public function menyala() : string 
    {
        return "smartphone menyala";
    }

    public function mati() : string 
    {
        return "smartphone mati";
    }

    public  function menampilkanlayar() : string 
    {
        return "menampilkan layar";
    }
}

//9.radio
class radio {
    public  string $ukuran;
    public  string $jenis;
    public  string $warna;

    public function menyala() : string 
    {
        return "kipas angin menyala";
    }

    public function mati() : string 
    {
        return "kipas angin mati";
    }

    public function menghasilansuara() : string 
    {   
        return "radio menghasilkan suara";
    }
}

//10. mesin cuci
class mesincuci {
    public string $merek;
    public string $kapasitas;
    public string $ukuran;

    public function menyala() : string 
    {
        return "kipas angin menyala";
    }

    public function mati() : string 
    {
        return "kipas angin mati";
    }
}

//11.botol
class botol {
    public string $warna;
    public string $ukuran;
    public string $bahan;
    public string $kapasitas;

    public function membuka() : string {
        return "membuka botol";
    }
}

//12.tas
class tas {
    public string $jenis;
    public string $kapasitas;
    public string $bahan;
    public string $warna;

    public function menutup() {
        return "menutup tas";
    }
}

//13. meja 
class meja {
    public string $bahan;
    public string $ukuran;
    public string $bentuk;
    public string $warna;

    public function menopangbarang() : string {
        return "meja menopang barang";
    }
}

//14. kursi
class kursi {
    public string $bahan;
    public string $tinggi;
    public string $warna;
    public string $bentuk;

    public function menopangtubuh() : string {
        return "kursi menopang tubuh";
    }
}

//15.jam dinding
class jamdinding {
    public string $bentuk;
    public string $ukuran;
    public string $warna;
    public string $tipe;

    public function menunjukanwktu() : string {
        return "jam menunjukan waktu";
    }
}

//16.papan tulis
class papantulis {
    public string $ukuran;
    public string $bahan;
    public string $warna;
    public string $jenis;

    public function menyediakanmediatulis () {
        return "papan tulis menyediakan media tulis";
    }
}

//17.kabel listrik
class kabellistrik{
    public string $bahan;
    public string $lebar;
    public string $bentuk;

    public function mengalirilistrik() :  string {
        return "kabel listrik mengaliri listrik";
    }
}

//18.payung
class payung {
    public string  $warna;
    public string $ukuran;
    public string $bahan;

    public function melidungidarihujan() {
        return "payung melindungi dari hujan";
    }
}

//19.sepeda
class sepeda {
    public $merek;
    public $jenis;
    public $warna;

    public function berbelok() {
        return "sepeda berbelok";
    }
}


//20.senter
class senter{
    public string $merek;
    public string $warna;
    public string $tipebatre;

    public function memancarkancahaya() {
        return "senter memancarkan cahaya";
    }
}