<?php 
class MobilSport extends Mobil {
    public $turbo = false;

    function aktifkanTurbo() {
        $this->turbo = true;
        return "Turbo diaktifkan untuk mobil";
    }
}

    

?>