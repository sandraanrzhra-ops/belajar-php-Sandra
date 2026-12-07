<?php

//CLASS INDUK (PARENT CLASS)

class Smartphone {

     // 1. PUBLIC: Bisa diakses dari mana saja
     public $merk;

     // 2. PROTECTED: Bisa diakses class induk dan turunannya
     protected $baterai;

     // 3. PRIVATE: HANYA Bbisa diakses di dalam class Smartphone
     private $kapasitasRAM;

     // Properti statis milik class
     public static $Jumlah_smartphone = 0;

     // CONSTRUCTOR 
     public function __constructor($merk, $baterai, $kapasitasRAM) {

         $this->merk = $merk;
         $this->baterai = $baterai;
         $this->kapasitasRAM = $kapasitasRAM;

         self::$Jumlah_smartphone++;

         echo "Smartphone {$this->merk} berhasil dibuat.<br>";
}

// DESTRUCTOR
public function __destructor () {

    echo "Objek samrtphone {$this->merk} telah dihapus.<br>";
}

// Method PUBLIC 
public function kapasitasRAM () {

     // Bisa mengakses private karena berada di class Smartphone
    echo $this->merk . "berisi" . $this->kapasitasRAM . "<br>";
}
// Method PUBLIC 
public function tampilkanData () {

     echo "Merk: " . $this->merk . "<br>";
     echo "Baterai: " . $this->baterai . "<br>";
     echo "KapasitasRAM: " . $this->kapasitasRAM . "<br>";
}

// Methos STATIC
public static function getJumlahSmartphone () {
    return self::$Jumlah_smartphone;
 }
}
// CLASS TURUNAN (CHILD CLASS)

class samsung extends Smartphone {

     // Method PUBLIC milik class Samsung 
     public function tampilkanInfosamsung () {

     echo "<br>Informasi Samsung</b><br>";

     // PUBLIC: Bisa diakses 
     echo "Merk: " . $this->merk . "<br>";

     // PROTECTED: Bisa diakses oleh class turunan 
     echo "Baterai: " . $this->baterai . "<br>";

     // PRIVATE: Tidak bisa diakses oleh class turunan Smartphone
     // echo $this->kapasitasRAN; //Akan menghasilkan error

     // memanggil method public milik class induk 
     $this->kapasitasRAM () ;
     }
}

// MEMBUAT OBJEK

// Objek dari class turunan
$samsung = new Samsung ("Samsung", "8", "5000MAH");

// objek dari class induk
$oppo = new Smartphone ("opppo", "8", "5000MAH");
$vivo = new Smartphone ("Vivo", "6", "4000MAH");
$infinix = new Smartphone ("Infnix", "4", "4000MAH"); 

echo "<hr>";

// MENGAKSES OBJEK 

// memnggil method class turunan 
$samsung->tampilkanInfoSamsung ();

echo "<hr>";

// Memanggil method class induk
$oppo->kapasitasRAM ();
$vivo->kapasitasRAM ();
$infinix->kapasitasRAM ();

echo "<hr>";

// MENGAKSES PROPERTI PUBLIC 

echo "Merk Samsung: " . $samsung->merk . "<br>";

// Protected dan private tidak bisa diakses langsung dari luar class
// echo $samsung->merk; // ERROR
// echo $samsung->kapasitasRAM; // ERROR

echo "<hr>";

// MENGAKSES PROPERTI STATIC 

echo "Total smartphone yang berhasil dibuat: "
     . Smartphone::getJumlahSmartphone () . "case.<br>";

echo "<hr>";

// MENGHAPUS OBJEK

unset ($samsung);

if (isset($samsung)) {

    echo "Objek masih ada di memori.<br>";
} else {
    echo "Objek samsung sudah tidak ada di memori.<br>";
}

?>