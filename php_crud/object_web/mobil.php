<?php 
class Mobil {
    var string $nama;
    var ?string $merk=null;
    var int $tahun;

    
    public function __construct(string $nama="", ?string $merk=null,  int $tahun=0){ 
        $this->nama = $nama;
        $this->merk = $merk;
        $this->tahun = $tahun;
    }

    function infoMobil(){
        return "Nama mobil: $this->nama <br>"
        ."Merk: $this->merk <br>"
        ."Tahun: $this->tahun<br>";   
    }

}
?>