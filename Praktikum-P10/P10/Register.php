<?php

require_once "Database.php";

class Register
{
    private $db;
    private $table = "user";
    private $error = "";

    public function __construct()
    {
    }

    public function register($nama, $username, $password, $level = 1)
    {
        $nama = trim($nama);
        $username = trim($username);

        if ($nama === "" || $username === "" || $password === "")
        {
            $this->error = "Nama, username, dan password wajib diisi.";
            return false;
        }

        if (strlen($nama) > 100 || strlen($username) > 100)
        {
            $this->error = "Nama atau username maksimal 100 karakter.";
            return false;
        }

        if ($this->db === null)
        {
            $this->db = new Database();
        }

        $existing = $this->db->select($this->table, array("username" => $username));
        if (count($existing) > 0)
        {
            $this->error = "Username sudah tersedia.";
            return false;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $data = array(
            "username" => $username,
            "password" => $hashedPassword,
            "nama" => $nama,
            "level" => (int)$level
        );

        $inserted = $this->db->insert($this->table, $data);
        if (!$inserted)
        {
            $this->error = "Registrasi gagal. Silakan coba lagi.";
            return false;
        }

        return true;
    }

    public function getError()
    {
        return $this->error;
    }
}
