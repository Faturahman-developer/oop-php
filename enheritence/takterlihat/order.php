<?php
class Order {
    protected string $idOrder;
    protected string $status;

    // setter & getter idOrder
    public function setIdOrder(string $idOrder) : void {
        $this->idOrder = $idOrder;
    }
    public function getIdOrder() : string {
        return $this->idOrder;
    }

    // setter & getter status
    public function setStatus(string $status) : void {
        $this->status = $status;
    }
    public function getStatus() : string {
        return $this->status;
    }

    // metode
    public function buatPesanan() : void {
        $this->status = "baru";
        echo "Pesanan dengan ID {$this->idOrder} telah dibuat. Status: {$this->status}.<br>";
    }

    public function ubahStatus(string $statusBaru) : void {
        $this->status = $statusBaru;
        echo "Pesanan dengan ID {$this->idOrder} diubah menjadi: {$this->status}.<br>";
    }

    public function batalkan() : void {
        $this->status = "dibatalkan";
        echo "Pesanan dengan ID {$this->idOrder} telah {$this->status}.<br>";
    }
}

class OrderOnline extends Order {
    private string $alamatPengiriman;

    // setter & getter alamatPengiriman
    public function setAlamatPengiriman(string $alamat) : void {
        $this->alamatPengiriman = $alamat;
    }
    public function getAlamatPengiriman() : string {
        return $this->alamatPengiriman;
    }

    // metode
    public function detailPesanan() : void {
        echo "Pesanan dengan ID {$this->idOrder}, status: {$this->status}, alamat pengiriman: {$this->alamatPengiriman}.<br>";
    }
}

$order1 = new OrderOnline();
$order1->setIdOrder("ftr123");
$order1->setAlamatPengiriman("Jl. Cihampelas NO.05");

$order1->buatPesanan();
$order1->ubahStatus("diproses");
$order1->ubahStatus("dikirim");
$order1->detailPesanan();
$order1->batalkan();
?>
