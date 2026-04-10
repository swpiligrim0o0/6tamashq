<?php 
class Avtomobil{
    public $marka;
    public $model;
    public $yil;
    public $narx;
    public function malumotChiqar($marka,$model,$yil,$narx){
        return "$marka $model ($yil) - $narx so'm";
    }
}
$malibu=new Avtomobil();
$malibu->marka="Chevrolet";
$malibu->model="Malibu";
$malibu->yil=2020;
$malibu->narx="180,000,000";
$mal=$malibu->malumotChiqar($malibu->marka,$malibu->model,$malibu->yil,$malibu->narx);
echo $mal;
echo "<br>";
$tucson=new Avtomobil();
$tucson->marka="Hyundai";
$tucson->model="Tucson";
$tucson->yil=2022;
$tucson->narx="350,000,000";
$tuc=$tucson->malumotChiqar($tucson->marka,$tucson->model,$tucson->yil,$tucson->narx);
echo $tuc;
echo "<br>";
$nexia=new Avtomobil();
$nexia->marka="Chevrolet";
$nexia->model="Nexia 3";
$nexia->yil=2023;
$nexia->narx="145,000,000";
$nex=$nexia->malumotChiqar($nexia->marka,$nexia->model,$nexia->yil,$nexia->narx);
echo $nex;
echo "<br>";
?>