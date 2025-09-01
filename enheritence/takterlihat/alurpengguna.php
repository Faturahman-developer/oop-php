<?php
class Pengguna {
    protected string $username;
    protected string $password;
    protected string $email;

    // setter & getter username
    public function setUsername(string $username) : void {
        $this->username = $username;
    }
    public function getUsername() : string {
        return $this->username;
    }

    // setter & getter password
    public function setPassword(string $password) : void {
        $this->password = $password;
    }
    public function getPassword() : string {
        return $this->password;
    }

    // setter & getter email
    public function setEmail(string $email) : void {
        $this->email = $email;
    }
    public function getEmail() : string {
        return $this->email;
    }

    // metode umum
    public function login() : void {
        echo "{$this->username} berhasil login.<br>";
    }

    public function logout() : void {
        echo "{$this->username} sudah logout.<br>";
    }

    public function gantiPassword() : void {
        echo "{$this->username} berhasil mengganti password.<br>";
    }
}

class Admin extends Pengguna {
    private string $role;

    // setter & getter role
    public function setRole(string $role) : void {
        $this->role = $role;
    }
    public function getRole() : string {
        return $this->role;
    }

    // metode khusus
    public function hapusPengguna(string $nama) : void {
        echo "Admin {$this->username} dengan role {$this->role} berhasil menghapus pengguna {$nama}.<br>";
    }
}

$user1 = new Admin();
$user1->setUsername("Faturahman");
$user1->setPassword("12345");
$user1->setEmail("faturahmanfirzi@gmail.com");
$user1->setRole("SuperAdmin");

$user1->login();
$user1->gantiPassword();
$user1->hapusPengguna("Andi");
$user1->logout();
?>
