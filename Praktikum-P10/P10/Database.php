<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "perpustakaan_p10";
    private $mysqli;

    public function __construct()
    {
        $this->mysqli = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->mysqli->connect_error)
        {
            die("Koneksi database gagal: " . $this->mysqli->connect_error);
        }
        $this->mysqli->set_charset("utf8mb4");
    }

    private function validateIdentifier($identifier)
    {
        if (!preg_match("/^[a-zA-Z0-9_]+$/", $identifier))
        {
            die("Identifier SQL tidak valid.");
        }
        return $identifier;
    }

    private function getParamTypes($values)
    {
        $types = "";
        foreach ($values as $value)
        {
            if (is_int($value))
            {
                $types .= "i";
            }
            elseif (is_float($value))
            {
                $types .= "d";
            }
            else
            {
                $types .= "s";
            }
        }
        return $types;
    }

    public function select($table, $where = null)
    {
        $tableName = $this->validateIdentifier($table);
        $sql = "SELECT * FROM " . $tableName;
        $values = array();

        if (is_array($where) && count($where) > 0)
        {
            $conditions = array();
            foreach ($where as $key => $value)
            {
                $column = $this->validateIdentifier($key);
                $conditions[] = $column . " = ?";
                $values[] = $value;
            }
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $stmt = $this->mysqli->prepare($sql);
        if (!$stmt)
        {
            die("Query gagal disiapkan: " . $this->mysqli->error);
        }

        if (count($values) > 0)
        {
            $types = $this->getParamTypes($values);
            $stmt->bind_param($types, ...$values);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $rows = array();

        if ($result)
        {
            while ($row = $result->fetch_assoc())
            {
                $rows[] = $row;
            }
        }

        $stmt->close();
        return $rows;
    }

    public function insert($table, $rows)
    {
        $tableName = $this->validateIdentifier($table);
        $columns = array();
        $placeholders = array();
        $values = array();

        foreach ($rows as $key => $value)
        {
            $columns[] = $this->validateIdentifier($key);
            $placeholders[] = "?";
            $values[] = $value;
        }

        $sql = "INSERT INTO " . $tableName . " (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $placeholders) . ")";
        $stmt = $this->mysqli->prepare($sql);
        if (!$stmt)
        {
            die("Query gagal disiapkan: " . $this->mysqli->error);
        }

        $types = $this->getParamTypes($values);
        $stmt->bind_param($types, ...$values);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    public function update($table, $field, $where)
    {
        $tableName = $this->validateIdentifier($table);
        $setClauses = array();
        $whereClauses = array();
        $values = array();

        foreach ($field as $key => $value)
        {
            $column = $this->validateIdentifier($key);
            $setClauses[] = $column . " = ?";
            $values[] = $value;
        }

        foreach ($where as $key => $value)
        {
            $column = $this->validateIdentifier($key);
            $whereClauses[] = $column . " = ?";
            $values[] = $value;
        }

        $sql = "UPDATE " . $tableName . " SET " . implode(", ", $setClauses) . " WHERE " . implode(" AND ", $whereClauses);
        $stmt = $this->mysqli->prepare($sql);
        if (!$stmt)
        {
            die("Query gagal disiapkan: " . $this->mysqli->error);
        }

        $types = $this->getParamTypes($values);
        $stmt->bind_param($types, ...$values);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    public function delete($table, $where)
    {
        $tableName = $this->validateIdentifier($table);
        $whereClauses = array();
        $values = array();

        foreach ($where as $key => $value)
        {
            $column = $this->validateIdentifier($key);
            $whereClauses[] = $column . " = ?";
            $values[] = $value;
        }

        $sql = "DELETE FROM " . $tableName . " WHERE " . implode(" AND ", $whereClauses);
        $stmt = $this->mysqli->prepare($sql);
        if (!$stmt)
        {
            die("Query gagal disiapkan: " . $this->mysqli->error);
        }

        $types = $this->getParamTypes($values);
        $stmt->bind_param($types, ...$values);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    public function __destruct()
    {
        if ($this->mysqli)
        {
            $this->mysqli->close();
        }
    }
}
