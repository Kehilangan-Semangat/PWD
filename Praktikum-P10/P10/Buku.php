<?php

require_once "Database.php";

class Buku
{
    private $db;
    private $table = "buku";

    public function __construct()
    {
        $this->db = new Database();
    }

    public function tampilBuku($where = null)
    {
        return $this->db->select($this->table, $where);
    }

    public function cariBukuById($id)
    {
        $hasil = $this->db->select($this->table, array("id" => (int)$id));
        if (count($hasil) > 0)
        {
            return $hasil[0];
        }
        return null;
    }

    public function tambahBuku($judul, $penulis, $edisi, $stok)
    {
        $data = array(
            "judul" => $judul,
            "penulis" => $penulis,
            "edisi" => $edisi,
            "stok" => (int)$stok
        );
        return $this->db->insert($this->table, $data);
    }

    public function ubahBuku($id, $judul, $penulis, $edisi, $stok)
    {
        $field = array(
            "judul" => $judul,
            "penulis" => $penulis,
            "edisi" => $edisi,
            "stok" => (int)$stok
        );
        $where = array("id" => (int)$id);
        return $this->db->update($this->table, $field, $where);
    }

    public function hapusBuku($id)
    {
        $where = array("id" => (int)$id);
        return $this->db->delete($this->table, $where);
    }
}
