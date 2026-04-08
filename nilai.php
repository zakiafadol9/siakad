<?php
class Nilai {
    private $mataKuliah;
    private $nilaiAngka;

    public function __construct($mataKuliah, $nilaiAngka) {
        $this->mataKuliah = $mataKuliah;
        $this->nilaiAngka = $nilaiAngka;
    }

    public function getGrade() {
        if ($this->nilaiAngka >= 85) return "A";
        elseif ($this->nilaiAngka >= 70) return "B";
        elseif ($this->nilaiAngka >= 60) return "C";
        else return "D";
    }

    public function getBobot() {
        switch ($this->getGrade()) {
            case "A": return 4;
            case "B": return 3;
            case "C": return 2;
            default: return 1;
        }
    }

    public function getMatkul() {
        return $this->mataKuliah;
    }

    public function getNilai() {
        return $this->nilaiAngka;
    }
}