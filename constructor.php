<?php

class Smartphone {
    public $merk;
    public $kapasitasRAM;
    public $baterai;

    public function __construct($merk, $kapasitasRAM, $baterai) {
        $this->merk = $merk;
        $this->kapasitasRAM = $kapasitasRAM;
        $this->baterai = $baterai;
    }
    public function isiBaterai() {
        echo $this->merk . "isi baterai" . $this->baterai . "MAH"; 
    }
}

// object 1
$oppo = new Smartphone("oppo", "8", "5000MAH");

// object 2
$vivo = new smartphone("vivo", "6", "4000MAH");

//object 3
$infinix = new Smartphone("imfinix", "4", "4000MAH");

// memenggil method 
$oppo->isiBaterai();
$vivo->isiBaterai();
$infinix->isiBaterai();

?>