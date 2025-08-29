<?php
class order {
    public string $idorder;
    public string $status;

    //setter id order
    public function setidorder(string $idorder) : void {
        $this->idorder = $idorder;
    }
    //getter id order
    public function getidorder() : string  {
        return $this->idorder;
    }

    //setter status
    public function setstatus(string $status) : void {
        $this->status = $statur;
    }
    //getter status
    public function getstatus() : string {
        return $this->status;
    }

    public function buatPesanan(): void {
        $this->status = "baru";
        echo "pesanan dengan id " . $this->getidorder() . " telah dibuat. status: " . $this->getstatus() . ".<br>";
    }

    public function ubahStatus(string $statusBaru): void {
        $this->status = $statusBaru;
        echo "pesanan dengan id " . $this->getidorder() . " diubah menjadi: " . $this->getstatus() . ".<br>";
    }

    public function batalkan(): void {
        $this->status = "dibatalkan";
        echo "pesanan dengan id " . $this->getidorder() . " telah " . $this->getstatus() . ".<br>";
    }
}


$order1 = new order();
$order1->setidorder("ftr123");

$order1->buatPesanan();
$order1->ubahStatus("diproses");
$order1->ubahStatus("dikirim");
$order1->batalkan();
?>
