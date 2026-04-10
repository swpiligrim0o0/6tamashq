<?php 
class Transport{
    public $nomi;
    public $tezlik;
    public $narxi;
    public function __construct($nomi,$tezlik,$narxi) {
        $this->nomi=$nomi;
        $this->tezlik=$tezlik;
        $this->narxi=$narxi;
    }
}
class Avtomobil extends Transport{
    public function binzinquyulishi(){
        return "bizin quyilyapti";
    }
}
class Velosiped extends Transport{
    public function zanjiriaylanishi(){
        return "zanjiri aylanyapti";
    }
}
$malibu=new Avtomobil("Malibu",170,"300,000,000");
$a=$malibu->binzinquyulishi();
echo "$a sodir bolyapti $malibu->nomi bilan <br>";
$velik=new Velosiped("Apche",20,"3,000,000");
$b=$velik->zanjiriaylanishi();
echo "$b sodir bolyapti $velik->nomi bilan <br>";
$damas=new Avtomobil("Damas",120,"50,000,000");
$c=$damas->binzinquyulishi();
echo "$c sodir bolyapti $damas->nomi bilan"
?>