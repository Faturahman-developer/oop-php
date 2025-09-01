<?php
class AkunBank {
    protected string $nomorRekening;
    protected float $saldo;
    protected string $namaPengguna;

    // setter & getter nomor rekening
    public function setNomorRekening(string $nomorRekening) : void {
        $this->nomorRekening = $nomorRekening;
    }
    public function getNomorRekening() : string {
        return $this->nomorRekening;
    }

    // setter & getter saldo
    public function setSaldo(float $saldo) : void {
        $this->saldo = $saldo;
    }
    public function getSaldo() : float {
        return $this->saldo;
    }

    // setter & getter nama pengguna
    public function setNamaPengguna(string $namaPengguna) : void {
        $this->namaPengguna = $namaPengguna;
    }
    public function getNamaPengguna() : string {
        return $this->namaPengguna;
    }

    // metode
    public function setor(float $jumlah) : void {
        $this->saldo += $jumlah;
        echo "{$this->namaPengguna} menyetor Rp{$jumlah}. Saldo sekarang: Rp{$this->saldo}.<br>";
    }

    public function tarik(float $jumlah) : void {
        if ($jumlah > $this->saldo) {
            echo "Saldo tidak cukup untuk penarikan Rp{$jumlah}.<br>";
        } else {
            $this->saldo -= $jumlah;
            echo "{$this->namaPengguna} menarik Rp{$jumlah}. Saldo sekarang: Rp{$this->saldo}.<br>";
        }
    }
}

class AkunBankPremium extends AkunBank {
    private string $level;

    // setter & getter level
    public function setLevel(string $level) : void {
        $this->level = $level;
    }
    public function getLevel() : string {
        return $this->level;
    }

    // metode
    public function dapatkanBonus(float $bonus) : void {
        $this->saldo += $bonus;
        echo "Akun Premium ({$this->level}) milik {$this->namaPengguna} mendapatkan bonus Rp{$bonus}. Saldo sekarang: Rp{$this->saldo}.<br>";
    }
}


$akun1 = new AkunBankPremium();
$akun1->setNomorRekening("1234567890");
$akun1->setSaldo(100000000);
$akun1->setNamaPengguna("Faturahman");
$akun1->setLevel("Gold");

$akun1->setor(500000);
$akun1->tarik(300000);
$akun1->dapatkanBonus(100000);
?>
