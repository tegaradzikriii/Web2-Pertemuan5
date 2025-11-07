<?php 
require_once 'mobil.php';
require_once 'mobilsport.php';

//objek mobil
$brio = new Mobil("Brio","Honda",2020);
echo $brio->infoMobil();

//objek mobil sport
$mustang = new MobilSport("Mustang","Ford",2021);
echo $mustang->infoMobil();
echo $mustang->aktifkanTurbo();

// $mobilsatu=new Mobil("Civic","Honda",2019);
// $mobildua=new Mobil("Avanza","Toyota",2018);

// echo "Nama : $mobilsatu->nama <br>";
// echo "Merk : $mobilsatu->merk <br>";
// echo "Tahun : $mobilsatu->tahun <br>";

// $mobilsatu->tambahKecepatan();
// echo "<br>";

// $mobildua=new Mobil();
// $mobildua->nama="Innova";
// $mobildua->merk="Toyota";
// $mobildua->warna="Putih";
// $mobildua->tahun= 2020;
// $mobildua->kecepatanMaksimal="180";

// echo "Nama : $mobildua->nama <br>";
// echo "Merk : $mobildua->merk <br>";
// echo "Warna : $mobildua->warna <br>";
// echo "Tahun : $mobildua->tahun <br>";
// echo "Kecepatan : $mobildua->kecepatanMaksimal <br> ";
// echo "<br>";

// $mobildua->tambahKecepatan();

// //var_dump($mobilsatu);
// //var_dump($mobildua);

// ?>