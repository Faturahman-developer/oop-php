<?php
//1. alur pengguna
class alurpengguna{
    public string $username;
    public string $password;
    public string $email;

    public function login() : string {
        return "user berhasil login";
    }

    public function logout() : string {
        return "user berhasil login";
    }

    public function gantipassword() : string {
        return "user mengganti password";
    }
}

//2.transaksi belaja
class transaksibelaja {
    public int $idtransaksi;
    public float $total;
    public string $status;

    public function diproses() : string {
        return "transksi sedang diproses";
    }

    public function dibayar() : string {
        return "transaksi dibayar";
    }

    public function dibatalkan() : string {
        return "transaksi dibatalkan";
    }
}

//3.aplikasi
class aplikasi{
    public string $nama;
    public string $versi;

    public function berjalan() : string {
        return "aplikasi sedang berjalan";
    }

    public function berhenti() : string {
        return "aplikasi dihentikan";
    }
}

//4.game
class game {
    public string $nama;
    public string $jumlahpemain;
    public string $level;

    public function dimainkan() : string {
        return "game sedang dimainkan";
    }

    public function dipause() : string {
        return "game dipause";
    }

    public function disave() : string {
        return "game disave";
    }
}

//5.database
class database {
    public string $nama;
    public float $ukuran;

    public function simpandata() : string {
        return "data berhasil disimpan";
    }

    public function updatedata() : string {
        return "data diperbarui";
    }

    public function hapusdata() : string {
        return "data dihapus";
    }
}

//6.notifikasi
class notifikasi {
    public string $pesan;
    public string $waktu;

    public function tampilkan() : string { 
        return "notifikasi ditampikan";
    }

    public function hapus() : string {
        return "notifikasi dihapus";
    }

    public function ditandai() : string {
        return "notifikasi ditandai";
    }
}

//7.pesan chat
class pesanchat {
    public string $isi;
    public string $pengiriman;

    public function kirim() : string {
        return "pesan berhasil dikirim";
    }

    public function baca() : string {
        return "pesan telah dibaca";
    }
}


//8.akun bank
class akunbank {
    public int $nomerrekening;
    public float $saldo;
    public string $namapengguna;

    public function setor(float $jumlah) : string {
        return "setor uang sebesar $jumlah berhasil";
    }

    public function tarik(float $jumlah) :string {
        return "tarik uang sebesar $jumlah berhasil";
    }
}

//9.order
class order {
    public int $idorder;
    public string $status;

    public function buatpesanan() : string {
        return "order dibuat";
    }

    public function ubahstatus() : string {
        return "oder diubah";
    }

    public function batalkan() : string {
        return "order dibatlkan";
    }
}

//10.event kalender
class eventkalender {
    public string $judul;
    public string $tanggal;
    public string $lokasi;

    public function tambahevent() : string {
        return "event ditambahkan kekalender";
    }

    public function ubahevent() : string {
        return "event diubah";
    }

    public function hapusevent() : string {
        return "event dihapus";
    }
}