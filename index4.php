<?php 
class Kitob{
    public $ism;
    public $muallif;
    public $sahifalar_soni;
    public $yil;
    public function __construct($ism,$muallif,$sahifalar_soni,$yil){
        $this->ism=$ism;
        $this->muallif=$muallif;
        if ($sahifalar_soni<0) {
            echo "Sahifalar yoq bo'lishi mumkin emas.";
        } else {
            $this->sahifalar_soni=$sahifalar_soni;
        }
        $this->yil=$yil;
    }
    public function malumot(){
        echo "Kitob nomi: ".$this->ism."<br>";
        echo "Muallif: ".$this->muallif."<br>";
        echo "Sahifalar soni: ".$this->sahifalar_soni."<br>";
        echo "Yil: ".$this->yil."<br>";
    }
}
$oqkema=new Kitob("O'qkema", "Abdulla Qodiriy", 200, 1930);
foreach ([$oqkema] as $kitob) {
    $kitob->malumot();  
}
$yashamoq=new Kitob("Yashamoq", "Yuy Hua", 150, 1935);
foreach ([$yashamoq] as $yash){
    $yash->malumot();
}
$ogayona=new Kitob("Ogayona","Ahmad Lutfiy Qozonchi",148,2024);
foreach ([$ogayona] as $ogay){
    $ogay->malumot();
}
$otgankunlar=new Kitob("otgankunlar","Abdulla Qodiriy",300,1926);
foreach ([$otgankunlar] as $otgan) {
    $otgan->malumot();
}
$binafshashuvlasi=new Kitob("Binafsha shuvlasi","Usoma Muslim",382,2026);
foreach ([$binafshashuvlasi] as $shuvla){
    $shuvla->malumot();
}
?>