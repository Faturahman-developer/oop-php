<?php
class pengguna {
    private string $username;
    private string $password;
    private string $email;

    //setter username
    public function setusername(string $username) : void {
        $this->username = $username;
    }
    //getter username
    public function getusername() : string {
        return $this->username;
    }

    //setter password
    public function setpassword(string $password) : void {
        $this->password = $password;
    }
    //getter password
    public function getpassword() : string {
        return $this->password;
    }

    //setter email
    public function setemail(string $email) : void {
        $this->email = $email;
    }
    //getter email
    public function getemail() : string {
        return $this->email;
    }

    public function login(): void {
        echo $this->getusername() . " berhasil login.<br>";
    }

    public function logout(): void {
        echo $this->getusername() . " sudah logout.<br>";
    }

    public function gantiPassword(): void {
        echo $this->getusername() . " berhasil mengganti password.<br>";
    }
}

$user1 = new pengguna();
$user1->setusername("faturahman");
$user1->setpassword("12345");
$user1->setemail("faturahmanfirzi@gmail.com");


$user1->login();
$user1->gantiPassword();
$user1->logout();
?>
