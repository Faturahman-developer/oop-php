<?php
class radio {
    public string $merek;
    public string $warna;
    public float $frekuensi;

    public function menyala(): void {
        echo "radio " . $this->merek . " dinyalakan.<br>";
    }

    public function setfrekuensi(float $channel): void {
        $this->frekuensi = $channel;
        echo "radio " . $this->merek . " disetel ke frekuensi " . $this->frekuensi . " mhz.<br>";
    }

    public function mati(): void {
        echo "radio " . $this->merek . " dimatikan.<br>";
    }
}

$radio = new radio();
$radio->merek = "sony";
$radio->warna = "hitam";

$radio->menyala();
$radio->setfrekuensi(101.2);
$radio->mati();