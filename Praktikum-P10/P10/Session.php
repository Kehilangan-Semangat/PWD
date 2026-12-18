<?php

require_once "Database.php";

class Session
{
    private $db;
    private $table = "user";
    public $username = "";
    public $login_user = "";
    public $login_level = 1;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE)
        {
            session_start();
        }
        $this->checkSession();
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["logout"]))
        {
            $this->logout();
        }
    }

    public function checkSession()
    {
        if (!isset($_SESSION["username"]) || $_SESSION["username"] === "")
        {
            header("Location: loginForm.php");
            exit;
        }

        if ($this->db === null)
        {
            $this->db = new Database();
        }

        $rows = $this->db->select($this->table, array("username" => $_SESSION["username"]));
        if (count($rows) === 0)
        {
            $_SESSION = array();
            if (session_status() === PHP_SESSION_ACTIVE)
            {
                session_destroy();
            }
            header("Location: loginForm.php");
            exit;
        }

        $this->username = $rows[0]["username"];
        $this->login_user = $rows[0]["nama"];
        $this->login_level = (int)$rows[0]["level"];
    }

    public function logout()
    {
        $_SESSION = array();
        if (ini_get("session.use_cookies"))
        {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                "",
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        if (session_status() === PHP_SESSION_ACTIVE)
        {
            session_destroy();
        }
        header("Location: loginForm.php?status=logout");
        exit;
    }
}
