<?php

class Smartphone {
    // Properti non-statis (milik objek, dakses dengan $this)
    public $merk;
    public $kapasitasRAM;
    public $baterai;

    // Properti statis (milik kelas/bersama, diakses dengan self::)
    public static $jumlah_Smartphone = 0;

    public function __construct($merk, $kapasitasRAM, $baterai) {
        // Menggunakan $this untuk mengisi data masing-masing objek
        $this->merk = $merk;
        $this->kapasitasRAM = $kapasitasRAM;
        $this->baterai = $baterai;
   
        // Menggunakan self:: untuk mengakses dan menambah nilai properti statis kelas
        self::$jumlah_Smartphone++;
    }
    // Otomatis dipanggil saaat objek dihapus atau script selesai
    public function __destruct() {
        echo "Objek Smartphone <b>{$this->merk}</b> telah dihapus dari memori komputer . <br>";
    }
    // Method non-statis (milik objek)
    public function isiBaterai() {
        echo $this->merk . " (" . $this->kapasitasRAM . ") isi baterai " . $this->baterai . "<br>";
    }

    // Method statis (milik kelas, diakses tanpa instsansiasi objek)
    public static function getJumlahSmartphone() {
        // Menggunakan self:: untuk mengakses properti statis di dalam method statis
        return self::$jumlah_Smartphone;
    }
}
// Membuat objek (Constructor dipanggil, self::$jumlah_Smartphone bertambah)
$oppo = new Smartphone("Oppo", "8", "5000MAH");
$vivo = new Smartphone("Vivo", "6", "4000MAH");
$infinix = new Smartphone("Infinix", "4", "4000MAH");

// Mwemanggil method objek menggunakan $this
$oppo->isiBaterai();
$vivo->isiBaterai();
$infinix->isiBaterai();

echo "<hr>";

// Memanggil method statis menggunakan nama kelas dan self:: (tanpa membuat objek baru)
echo "Total Smartphone yang berhasil dibuat: " . Smartphone::getJumlahSmartphone() . "baterai . <br>";

unset($oppo);
if (isset($oppo)) {
    echo "Status: Objek masih ada di memori. <br>";
    $oppo->isiBaterai();
}else{
    echo "sudah tidak ada di memori <br>";
}

?>
