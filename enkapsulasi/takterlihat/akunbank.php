<?php
class akunbank {
    private string $nomorRekening;
    private float $saldo;
    private string $namaPengguna;

    //setter nomer rekening
    public function setnomorrekening(string $nomerrekening) : void {
        $this->nomerrekening = $nomerrekening;
    }
    //getter nomer rekening
    public function  getnomerrekening() : string {
        return $this->nomerrekening;
    }

    //setter saldo
    public function setsaldo(float $saldo) : void {
        $this->saldo = $saldo;
    }
    //getter saldo
    public function getsaldo() : float {
        return $this->saldo;
    }

    //setter nama pengguna
    public function setnamapengguna(string $namapengguna) : void {
        $this->namapengguna = $namapengguna;
    }
    //getter nama pengguna
    public function getnamapengguna() : string {
        return $this->namapengguna;
    }
    
    public function setor(float $jumlah): void {
        $this->saldo += $jumlah;
        echo $this->getnamapengguna() . " menyetor Rp" . $jumlah . ". Saldo sekarang: Rp" . $this->getsaldo() . ".<br>";
    }

    public function tarik(float $jumlah): void {
        $this->saldo -= $jumlah;
        echo $this->getnamapengguna() . " menarik Rp" . $jumlah . ". Saldo sekarang: Rp" . $this->getsaldo() . ".<br>";
    }
}

$akun1 = new akunbank();
$akun1->setnomorRekening("1234567890");
$akun1->setsaldo(100000000);
$akun1->setnamapengguna("faturahman");


$akun1->setor(500000);
$akun1->tarik(300000);
?>
