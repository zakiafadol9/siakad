<?php
require_once "User.php";
require_once "CetakLaporan.php";

class Mahasiswa extends User implements CetakLaporan {

    private $nim;
    private $mataKuliah = [];

    public function __construct($nama, $nim) {
        parent::__construct($nama);
        $this->nim = $nim;
    }

    public function getNim() {
        return $this->nim;
    }

    public function tambahMataKuliah($mk) {
        $this->mataKuliah[] = $mk;
    }

    public function getMataKuliah() {
        return $this->mataKuliah;
    }

    public function hitungIPK() {
        $totalBobot = 0;
        $totalSKS = 0;

        foreach ($this->mataKuliah as $mk) {
            $totalBobot += $mk->getBobot() * $mk->getSks();
            $totalSKS += $mk->getSks();
        }

        return $totalSKS ? $totalBobot / $totalSKS : 0;
    }

    public function cetak() {
        echo "<h2>KHS Mahasiswa</h2>";
        echo "Nama: " . $this->getNama() . "<br>";
        echo "NIM: " . $this->nim . "<br><br>";

        echo "<table border='1' cellpadding='5'>
                <tr>
                    <th>Mata Kuliah</th>
                    <th>Nilai</th>
                    <th>SKS</th>
                </tr>";

        foreach ($this->mataKuliah as $mk) {
            echo "<tr>
                    <td>{$mk->getNama()}</td>
                    <td>{$mk->getNilai()}</td>
                    <td>{$mk->getSks()}</td>
                  </tr>";
        }

        echo "</table><br>";
        echo "IPK: " . round($this->hitungIPK(), 2);
    }
}