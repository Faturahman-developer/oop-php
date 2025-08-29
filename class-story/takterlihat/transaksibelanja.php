<?php
class transaksi {
    public int $idtransaksi;
    public float $total;
    public string $status;

    public function diproses(): void {
        echo "transaksi #" . $this->idtransaksi . " sedang diproses.<br>";
    }

    public function dibayar(): void {
        echo "transaksi #" . $this->idtransaksi . " dengan total Rp" . $this->total . " sudah dibayar.<br>";
    }

    public function dibatalkan(): void {
        echo "transaksi #" . $this->idtransaksi . " telah dibatalkan.<br>";
    }
}

$transaksi1 = new transaksi();
$transaksi1->idtransaksi = 101;
$transaksi1->total = 250000;
$transaksi1->status = "baru";

$transaksi1->diproses();
$transaksi1->dibayar();
$transaksi1->dibatalkan();
?>
