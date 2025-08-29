<?php
class order {
    public string $idorder;
    public string $status;

    public function buatPesanan(): void {
        $this->status = "baru";
        echo "pesanan dengan id " . $this->idorder . " telah dibuat. status: " . $this->status . ".<br>";
    }

    public function ubahStatus(string $statusBaru): void {
        $this->status = $statusBaru;
        echo "pesanan dengan id " . $this->idorder . " diubah menjadi: " . $this->status . ".<br>";
    }

    public function batalkan(): void {
        $this->status = "dibatalkan";
        echo "pesanan dengan id " . $this->idorder . " telah " . $this->status . ".<br>";
    }
}


$order1 = new order();
$order1->idorder = "FTR123";

$order1->buatPesanan();
$order1->ubahStatus("diproses");
$order1->ubahStatus("dikirim");
$order1->batalkan();
?>
