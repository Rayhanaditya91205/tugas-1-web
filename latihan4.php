<?php
class Kendaraan {
    var $merek;
    function setMerek($merek) {
        $this->merek = $merek;
    }
}

class Motor extends Kendaraan {
    function jalan() {
        echo "Motor " . $this->merek . " sedang digas!";
    }
}

$motor_baru = new Motor();
$motor_baru->setMerek("Yamaha");
$motor_baru->jalan();
?>