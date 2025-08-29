<?php
class akunbank {
    public string $nomorRekening;
    public float $saldo;
    public string $namaPengguna;

    public function setor(float $jumlah): void {
        $this->saldo += $jumlah;
        echo $this->namaPengguna . " menyetor Rp" . $jumlah . ". Saldo sekarang: Rp" . $this->saldo . ".<br>";
    }

    public function tarik(float $jumlah): void {
        $this->saldo -= $jumlah;
        echo $this->namaPengguna . " menarik Rp" . $jumlah . ". Saldo sekarang: Rp" . $this->saldo . ".<br>";
    }
}

$akun1 = new akunbank();
$akun1->nomorRekening = "1234567890";
$akun1->saldo = 1000000;
$akun1->namaPengguna = "fatur";


echo "akun bank milik " . $akun1->namaPengguna . " dengan nomor rekening " . $akun1->nomorRekening . " memiliki saldo awal Rp" . $akun1->saldo . ".<br>";

$akun1->setor(500000);
$akun1->tarik(300000);
?>
