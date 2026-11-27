<?php
class Hewan
{
    private $nama;
    Private $umur;

    public function setNama($nama)
    {
        $this->nama = $nama;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function setumur($umur)
    {
        $this->umur = $umur;
    }

    public function getumur()
    {
        return $this->umur;
    }
}