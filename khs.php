<?php
require_once "Mahasiswa.php";

class KHS {

    private $mahasiswa;

    public function __construct($mahasiswa) {
        $this->mahasiswa = $mahasiswa;
    }

    public function tampilkan() {
        $this->mahasiswa->cetak();
    }
}