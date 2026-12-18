<?php

require_once "Database.php";

class Login
{
    private $db;
    private $table = "user";
    private $error = "";

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE)
        {
            session_start();
        }
    }

    public function isLoggedIn()
    {
        return isset($_SESSION["username"]) && $_SESSION["username"] !== "";
    }

    public function login($username, $password)
    {
        $username = trim($username);

        if ($username === "" || $password === "")
        {
            $this->error = "Username dan password wajib diisi.";
            return false;
        }

        if ($this->db === null)
        {
            $this->db = new Database();
        }

        $users = $this->db->select($this->table, array("username" => $username));
        if (count($users) === 1 && password_verify($password, $users[0]["password"]))
        {
            session_regenerate_id(true);
            $_SESSION["username"] = $users[0]["username"];
            $_SESSION["nama"] = $users[0]["nama"];
            $_SESSION["level"] = (int)$users[0]["level"];
            return true;
        }

        $this->error = "Username atau password salah.";
        return false;
    }

    public function getError()
    {
        return $this->error;
    }
}
