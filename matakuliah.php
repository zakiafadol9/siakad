<?php

class MataKuliah {

    private $nama;
    private $nilai;
    private $sks;

    public function __construct($nama, $nilai, $sks) {
        $this->nama = $nama;
        $this->nilai = $nilai;
        $this->sks = $sks;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getNilai() {
        return $this->nilai;
    }

    public function getSks() {
        return $this->sks;
    }

    public function getBobot() {
        switch ($this->nilai) {
            case 'A': return 4;
            case 'B': return 3;
            case 'C': return 2;
            case 'D': return 1;
            default: return 0;
        }
    }
}