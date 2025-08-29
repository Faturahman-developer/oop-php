<?php
class transaksi {
    public int $idtransaksi;
    public float $total;
    public string $status;

    //setter id transaksi
    public function setidtransaksi(int $idtransaksi) : void {
        $this->idtransaksi = $idtransaksi;
    }
    //getter id transaksi
    public function getidtransaksi() : int {
        return $this->idtransaksi;
    }

    //setter total
    public function settotal(float $total) : void {
        $this->total = $total;
    }
    //getter total
    public function gettotal() : float {
        return $this->total;
    }

    //setter status
    public function setstatus(string $status) : void {
        $this->status = $status;
    }
    //getter status
    public function getstatus() : string {
        return $this->status;
    }
    public function diproses(): void {
        echo "transaksi #" . $this->getidtransaksi() . " sedang diproses.<br>";
    }

    public function dibayar(): void {
        echo "transaksi #" . $this->getidtransaksi() . " dengan total Rp" . $this->gettotal() . " sudah dibayar.<br>";
    }

    public function dibatalkan(): void {
        echo "transaksi #" . $this->getidtransaksi() . " telah dibatalkan.<br>";
    }
}

$transaksi1 = new transaksi();
$transaksi1->setidtransaksi(123);
$transaksi1->settotal(1000000);
$transaksi1->setstatus("prioritas");

$transaksi1->diproses();
$transaksi1->dibayar();
$transaksi1->dibatalkan();
?>
