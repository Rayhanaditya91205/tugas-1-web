<?php
class Mahasiswa {
    public $nim;
    public $nama;
    public $jurusan;

    function tampilBiodata() {
        echo "=== Biodata Mahasiswa ===<br>";
        echo "NIM: " . $this->nim . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Jurusan: " . $this->jurusan . "<br>";
    }
}

$mhs1 = new Mahasiswa();
$mhs1->nim = "A11.2023.12345"; // Ganti dengan NIM kamu
$mhs1->nama = "Rayhan";
$mhs1->jurusan = "Teknik Informatika";

$mhs1->tampilBiodata();
?>