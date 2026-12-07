<?php

class Smartphone {
    public $merk ;
    public $kapasitasRAM ;
    public $baterai ;

    public function __construct ($merk, $kapasitasRAM, $baterai) {
        $this -> merk = $merk ;
        $this -> kapasitasRAM = $kapasitasRAM ;
        $this -> baterai = $baterai ;
    }
    public function isibaterai () {
        echo $this -> merk . " isibaterai " . $this -> baterai . "<br>" ;
    }
}

//object
$hpAsep = new  Smartphone ("samsung", "8", "5000 MAH") ;

//memanggil method
$hpAsep -> isibaterai () ;

?>