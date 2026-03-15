<?php
class Mobil {
    public $nama;
    public $merk;
    public $warna;

    function tambahKecepatan() {
        echo "Kecepatan mobil bertambah...<br>";
    }

    function ngerem() {
        echo "Mobil sedang mengerem...<br>";
    }
}

$mobil1 = new Mobil();
$mobil1->nama = "Avanza";
$mobil1->merk = "Toyota";
$mobil1->warna = "Hitam";

echo "Mobil: " . $mobil1->nama . " " . $mobil1->merk . " Warna: " . $mobil1->warna . "<br>";
$mobil1->tambahKecepatan();
?>