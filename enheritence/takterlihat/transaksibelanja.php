<?php
class Transaksi {
    protected int $idtransaksi;
    protected float $total;
    protected string $status;

    // setter & getter id transaksi
    public function setIdTransaksi(int $idtransaksi) : void {
        $this->idtransaksi = $idtransaksi;
    }
    public function getIdTransaksi() : int {
        return $this->idtransaksi;
    }

    // setter & getter total
    public function setTotal(float $total) : void {
        $this->total = $total;
    }
    public function getTotal() : float {
        return $this->total;
    }

    // setter & getter status
    public function setStatus(string $status) : void {
        $this->status = $status;
    }
    public function getStatus() : string {
        return $this->status;
    }

    // metode
    public function diproses(): void {
        echo "Transaksi #{$this->idtransaksi} sedang diproses.<br>";
    }

    public function dibayar(): void {
        echo "Transaksi #{$this->idtransaksi} dengan total Rp{$this->total} sudah dibayar.<br>";
    }

    public function dibatalkan(): void {
        echo "Transaksi #{$this->idtransaksi} telah dibatalkan.<br>";
    }
}

class TransaksiOnline extends Transaksi {
    private string $metodePembayaran;

    // setter & getter metodePembayaran
    public function setMetodePembayaran(string $metodePembayaran) : void {
        $this->metodePembayaran = $metodePembayaran;
    }
    public function getMetodePembayaran() : string {
        return $this->metodePembayaran;
    }

    // metode
    public function detailTransaksi(): void {
        echo "Detail Transaksi Online:<br>";
        echo "- ID: {$this->idtransaksi}<br>";
        echo "- Total: Rp{$this->total}<br>";
        echo "- Status: {$this->status}<br>";
        echo "- Metode Pembayaran: {$this->metodePembayaran}<br>";
    }
}

$transaksi1 = new TransaksiOnline();
$transaksi1->setIdTransaksi(123);
$transaksi1->setTotal(1000000);
$transaksi1->setStatus("prioritas");
$transaksi1->setMetodePembayaran("Transfer Bank");

$transaksi1->diproses();
$transaksi1->dibayar();
$transaksi1->dibatalkan();
$transaksi1->detailTransaksi();
?>
