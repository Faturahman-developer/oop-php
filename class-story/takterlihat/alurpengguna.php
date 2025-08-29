<?php
class pengguna {
    public string $username;
    public string $password;
    public string $email;

    public function login(): void {
        echo $this->username . " berhasil login.<br>";
    }

    public function logout(): void {
        echo $this->username . " sudah logout.<br>";
    }

    public function gantiPassword(): void {
        echo $this->username . " berhasil mengganti password.<br>";
    }
}

$user1 = new pengguna();
$user1->username = "fatur";
$user1->password = "12345";
$user1->email = "fatur@example.com";


$user1->login();
$user1->gantiPassword();
$user1->logout();
?>
